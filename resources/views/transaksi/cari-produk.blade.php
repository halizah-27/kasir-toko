<form action="" method="get" id="formCariProduk">
    <div class="input-group">
        <input type="text" class="form-control" placeholder="Nama Produk" id="searchProduk">
        <div class="input-group-append">
            <button type="submit" class="btn btn-primary">
                Cari
            </button>
        </div>
    </div>
</form>

<table class="table table-sm mt-3">
    <thead>
        <tr>
            <th colspan="2" class="border-0">Hasil Pencarian :</th>
        </tr>
    </thead>
    <tbody id="resultProduk"></tbody>
</table>

<!-- Modal Input Quantity -->
<div class="modal fade" id="modalQuantity" tabindex="-1" role="dialog" aria-labelledby="modalQuantityLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalQuantityLabel">Input Quantity</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="formQuantity">
                    <div class="form-group">
                        <label for="namaProdukModal">Nama Produk:</label>
                        <input type="text" class="form-control" id="namaProdukModal" readonly>
                    </div>
                    <div class="form-group">
                        <label for="quantityInput">Quantity:</label>
                        <input type="number" class="form-control" id="quantityInput" min="1" value="1" required>
                    </div>
                    <input type="hidden" id="kodeProdukModal">
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-success" id="btnTambahProduk">
                    <i class="fas fa-plus mr-1"></i> Tambah Produk
                </button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    $(function() {
        $('#formCariProduk').submit(function(e) {
            e.preventDefault();
            const search = $('#searchProduk').val();
            if (search.length >= 3) {
                fetchCariProduk(search);
            }
        });

        // Event handler untuk tombol tambah produk di modal
        $('#btnTambahProduk').click(function() {
            const kodeProduk = $('#kodeProdukModal').val();
            const quantity = $('#quantityInput').val();
            
            if (kodeProduk && quantity && quantity > 0) {
                addItemWithQuantity(kodeProduk, quantity);
                $('#modalQuantity').modal('hide');
                resetModal();
            } else {
               Swal.fire({
  title: "Quantity Tidak diketahui",
  text: "Apakah anda lupa memasukkan quantity ?",
  icon: "question"
});
            }
        });

        // Reset modal ketika ditutup
        $('#modalQuantity').on('hidden.bs.modal', function () {
            resetModal();
        });
    });

    function fetchCariProduk(search) {
        $.getJSON("/transaksi/produk", {
            search: search
        },
        function(response) {
            $('#resultProduk').html('');
            response.forEach(item => {
                addResultProduk(item);
            });
        });
    }

    function addResultProduk(item) {
        const { nama_produk, kode_produk } = item;
        const btn = `<button type="button"
            class="btn btn-xs btn-success" onclick="showQuantityModal('${kode_produk}', '${nama_produk}')">
            Add
        </button>`;
        const row = `<tr>
            <td>${nama_produk}</td>
            <td class="text-right">${btn}</td>
        </tr>`;
        $('#resultProduk').append(row);
    }

    function showQuantityModal(kodeProduk, namaProduk) {
        $('#kodeProdukModal').val(kodeProduk);
        $('#namaProdukModal').val(namaProduk);
        $('#quantityInput').val(1);
        $('#modalQuantity').modal('show');
        
        // Focus pada input quantity
        setTimeout(function() {
            $('#quantityInput').focus().select();
        }, 500);
    }

    function addItemWithQuantity(kodeProduk, quantity) {
        $.ajax({
            type: "POST",
            url: "/cart",
            data: {
                kode_produk: kodeProduk,
                quantity: quantity,
                _token: $('meta[name="csrf-token"]').attr('content')
            },
            dataType: "json",
            success: function(response) {
                // Refresh cart jika ada function fetchCart
                if (typeof fetchCart === 'function') {
                    fetchCart();
                }
                
                // Tampilkan pesan sukses
                showSuccessMessage(response.message || 'Produk berhasil ditambahkan');
            },
            error: function(xhr) {
                let errorMessage = 'Terjadi kesalahan';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMessage = xhr.responseJSON.message;
                } else if (xhr.responseJSON && xhr.responseJSON.errors) {
                    const errors = xhr.responseJSON.errors;
                    errorMessage = Object.values(errors).flat().join(', ');
                }
                 Swal.fire({
        icon: 'error',
        title: 'Oops!',
        text: errorMessage,
        showConfirmButton: true
    });
            }
        });
    }

    function resetModal() {
        $('#kodeProdukModal').val('');
        $('#namaProdukModal').val('');
        $('#quantityInput').val(1);
    }

    function showSuccessMessage(message) {
    Swal.fire({
        icon: 'success',
        title: 'Berhasil!',
        text: message,
        showConfirmButton: false,
        timer: 2000
    });
}

</script>
@endpush