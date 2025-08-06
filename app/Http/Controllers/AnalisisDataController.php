<?php

namespace App\Http\Controllers;

use App\Models\HistoryReference;
use App\Models\HistoryTransaksi;
use App\Models\Reference;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Collection;
use Illuminate\Support\Arr;
use Ramsey\Uuid\Uuid;

class AnalisisDataController extends Controller
{
    //
    public function index()
    {
        return view('analisisData.index');
    }

    public function testing()
    {
        return view('analisisData.testing');
    }

    public function analisis(Request $request)
    {
        if ($request->method() === 'GET') {
            return redirect()->route('analisisData.index')->with('info', 'Maaf, harap ulang upload dataset anda');
        }

        $request->validate([
            'excelApriori' => 'required|mimes:xlsx,xls'
        ]);


        $file = $request->file('excelApriori');
        $data = Excel::toCollection(null, $file)->first();

        // Skip baris header pertama
        $data->shift();

        $transactions = [];
        $allItems = [];

        $reference = Reference::find(1);
        $minSupport = $reference->support / 100;
        $minConfidence = $reference->confidence / 100;

        $historyReference = HistoryReference::create([
            'uuid' => (string) Uuid::uuid4()->toString(),
            'support' => $reference->support,
            'confidence' => $reference->confidence,
        ]);



        foreach ($data as $row) {
            $id = $row[0]; // Transaksi_Id
            $material = $row[4]; // Nama_Material

            if (!$id || !$material) continue;

            if (!isset($transactions[$id])) {
                $transactions[$id] = [];
            }

            HistoryTransaksi::create([
                'uuid' => (string) Uuid::uuid4()->toString(),
                'uuid_history_reference' => $historyReference->uuid,
                'transaksi_id' => $row[0],
                'tanggal' => $row[1],
                'tujuan' => $row[2],
                'material' => $row[3],
                'nama_material' => $row[4],
            ]);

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

        return view('analisisData.result', compact('data'));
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
