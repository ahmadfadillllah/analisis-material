<div class="modal fade" id="deleteHistory{{ $his->uuid }}" aria-hidden="true" aria-labelledby="..." tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-body text-center p-5">
                <lord-icon
                    src="../tdrtiskw.json"
                    trigger="loop"
                    colors="primary:#f7b84b,secondary:#405189"
                    style="width:130px;height:130px">
                </lord-icon>
                <div class="mt-0 pt-4">
                    <h4>Yakin menghapus history ini?</h4>
                    <p class="text-muted"> Data yang dihapus tidak bisa kembali</p>
                    <!-- Toogle to second dialog -->
                    <a href="{{ route('historyEntri.delete', $his->uuid) }}" type="button"  class="btn btn-danger">Hapus</a>
                </div>
            </div>
        </div>
    </div>
</div>
