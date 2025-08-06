<?php

namespace App\Http\Controllers;

use App\Models\HistoryTransaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HistoryEntriController extends Controller
{
    //
    public function index()
    {
        $history = DB::table('history_reference as hr')
        ->select(
            'hr.uuid',
            'hr.statusenabled',
            'hr.support',
            'hr.confidence',
            'hr.created_at'
        )->where('hr.statusenabled', true)->orderByDesc('hr.created_at')->get();

        return view('historyEntri.index', compact('history'));
    }

    public function show(Request $request, $uuid)
    {
        $data = DB::table('history_reference as hr')
            ->leftJoin('history_transaksi as ht', 'hr.uuid', 'ht.uuid_history_reference')
            ->select(
                'hr.uuid as reference_uuid',
                'hr.statusenabled',
                'hr.support',
                'hr.confidence',
                'ht.transaksi_id',
                'ht.tanggal',
                'ht.tujuan',
                'ht.material',
                'ht.nama_material',
            )
            ->where('hr.statusenabled', true)
            ->where('hr.uuid', $uuid)
            ->get();

        // Ambil support dan confidence dari baris pertama saja
        $minSupport = $data->first()->support / 100;
        $minConfidence = $data->first()->confidence / 100;

        $transactions = [];
        $allItems = [];

        foreach ($data as $row) {
            $id = $row->transaksi_id;
            $material = $row->nama_material;

            if (!$id || !$material) continue;

            if (!isset($transactions[$id])) {
                $transactions[$id] = [];
            }

            $transactions[$id][] = trim($material);
            $allItems[] = trim($material);
        }

        $transactions = array_values($transactions);
        $uniqueItems = array_unique($allItems);

        $totalTransactions = count($transactions);

        // Hitung Frequent Itemsets
        $frequentItemsets = [];
        foreach ($uniqueItems as $item) {
            $count = 0;
            foreach ($transactions as $transaction) {
                if (in_array($item, $transaction)) {
                    $count++;
                }
            }

            $support = $count / $totalTransactions;
            if ($support >= $minSupport) {
                $frequentItemsets[json_encode([$item])] = [
                    'items' => [$item],
                    'support' => round($support, 4)
                ];
            }
        }
        $k = 2;
        $prevItemsets = array_keys($frequentItemsets);
        do {
            $candidates = [];

            $itemArray = [];
            foreach ($prevItemsets as $key) {
                $itemArray[] = json_decode($key);
            }

            $combinations = [];
            foreach ($itemArray as $i => $set1) {
                for ($j = $i + 1; $j < count($itemArray); $j++) {
                    $set2 = $itemArray[$j];
                    $merged = array_unique(array_merge($set1, $set2));
                    sort($merged);
                    if (count($merged) == $k) {
                        $combinations[] = $merged;
                    }
                }
            }

            $combinations = array_map("unserialize", array_unique(array_map("serialize", $combinations)));

            $nextItemsets = [];
            foreach ($combinations as $combo) {
                $count = 0;
                foreach ($transactions as $transaction) {
                    if (count(array_intersect($combo, $transaction)) == count($combo)) {
                        $count++;
                    }
                }

                $support = $count / $totalTransactions;
                if ($support >= $minSupport) {
                    $nextItemsets[json_encode($combo)] = [
                        'items' => $combo,
                        'support' => round($support, 4)
                    ];
                }
            }

            if (count($nextItemsets) == 0) break;

            $frequentItemsets = array_merge($frequentItemsets, $nextItemsets);
            $prevItemsets = array_keys($nextItemsets);
            $k++;
        } while (true);

        $rules = [];
        foreach ($frequentItemsets as $key => $itemset) {
            $items = $itemset['items'];
            if (count($items) < 2) continue;

            $subsets = $this->generateSubsets($items);
            foreach ($subsets as $antecedent) {
                $consequent = array_diff($items, $antecedent);
                if (empty($consequent)) continue;

                $antecedentCount = 0;
                $consequentCount = 0;
                $supportCount = 0;

                foreach ($transactions as $transaction) {
                    $hasAntecedent = count(array_intersect($antecedent, $transaction)) == count($antecedent);
                    $hasConsequent = count(array_intersect($consequent, $transaction)) == count($consequent);
                    $hasBoth = count(array_intersect($items, $transaction)) == count($items);

                    if ($hasAntecedent) $antecedentCount++;
                    if ($hasConsequent) $consequentCount++;
                    if ($hasBoth) $supportCount++;
                }

                if ($antecedentCount == 0 || $consequentCount == 0) continue;

                $supportAB = $supportCount / count($transactions);
                $supportB = $consequentCount / count($transactions);
                $confidence = $supportCount / $antecedentCount;
                $lift = $confidence / $supportB;

                if ($confidence >= $minConfidence) {
                    $rules[] = [
                        'antecedent' => array_values($antecedent),
                        'consequent' => array_values($consequent),
                        'confidence' => round($confidence, 4),
                        'support' => round($supportAB, 4),
                        'lift' => round($lift, 4),
                    ];
                }
            }
        }


        $data = [
            'summary' => [
                'total_transactions' => $totalTransactions,
                'unique_materials' => count($uniqueItems),
                'min_support' => $minSupport,
                'min_confidence' => $minConfidence
            ],
            'frequent_itemsets' => $frequentItemsets,
            'association_rules' => $rules
        ];

        return view('historyEntri.show', compact('data'));
    }

    // Subset rules
    private function generateSubsets(array $items)
    {
        $results = [];
        $total = pow(2, count($items));

        for ($i = 1; $i < $total - 1; $i++) {
            $subset = [];
            for ($j = 0; $j < count($items); $j++) {
                if (($i >> $j) & 1) {
                    $subset[] = $items[$j];
                }
            }
            $results[] = $subset;
        }

        return $results;
    }
}
