<?php
require_once '../config/database.php';
require_once '../includes/auth.php';

if(!$auth->isLoggedIn()) {
    header("Location: login.php");
    exit();
}

// Get statistics
$totalHilang = $db->query("SELECT COUNT(*) as count FROM barang_hilang WHERE status = 'Hilang'")->fetch_assoc()['count'];
$totalDitemukan = $db->query("SELECT COUNT(*) as count FROM barang_hilang WHERE status = 'Ditemukan'")->fetch_assoc()['count'];
$totalPencarian = $db->query("SELECT COUNT(*) as count FROM barang_hilang WHERE status = 'Dalam Pencarian'")->fetch_assoc()['count'];
$totalBarang = $db->query("SELECT COUNT(*) as count FROM barang_hilang")->fetch_assoc()['count'];

$currentUser = $auth->getCurrentUser();
?>
<?php include '../includes/header.php'; ?>

<div class="fade-in">
    <h2 class="mb-4"><i class="fas fa-chart-line"></i> Dashboard Overview</h2>
    
    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="stats-card">
                <i class="fas fa-box" style="color: #d35400;"></i>
                <h3><?php echo $totalBarang; ?></h3>
                <p>Total Barang</p>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="stats-card">
                <i class="fas fa-times-circle" style="color: #e74c3c;"></i>
                <h3><?php echo $totalHilang; ?></h3>
                <p>Masih Hilang</p>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="stats-card">
                <i class="fas fa-check-circle" style="color: #27ae60;"></i>
                <h3><?php echo $totalDitemukan; ?></h3>
                <p>Sudah Ditemukan</p>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="stats-card">
                <i class="fas fa-search" style="color: #f39c12;"></i>
                <h3><?php echo $totalPencarian; ?></h3>
                <p>Dalam Pencarian</p>
            </div>
        </div>
    </div>
    
    <!-- Garis Pembatas -->
    <hr class="my-4" style="border-top: 2px solid #e0e0e0; opacity: 0.5;">
    
    <!-- Data Table Card -->
    <div class="card">
        <div class="card-header">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <i class="fas fa-table"></i> 
                    <span class="ms-2">Daftar Barang Hilang</span>
                </div>
                <button class="btn btn-primary btn-sm" onclick="showAddBarangModal()">
                    <i class="fas fa-plus"></i> Tambah Barang
                </button>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table id="barangTable" class="display" style="width:100%">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nama Barang</th>
                            <th>Lokasi Hilang</th>
                            <th>Tanggal Hilang</th>
                            <th>Deskripsi</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Data akan di-load via AJAX DataTables -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah/Edit Barang -->
<div class="modal fade" id="barangModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Tambah Barang Hilang</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="barangForm">
                    <input type="hidden" id="barang_id" name="barang_id">
                    <div class="mb-3">
                        <label class="form-label">Nama Barang <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="nama_barang" name="nama_barang" placeholder="Masukkan nama barang" required>
                        <div class="invalid-feedback">Nama barang harus diisi</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Lokasi Hilang <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="lokasi" name="lokasi" placeholder="Masukkan lokasi hilang" required>
                        <div class="invalid-feedback">Lokasi harus diisi</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tanggal Hilang <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" id="tanggal_hilang" name="tanggal_hilang" required>
                        <div class="invalid-feedback">Tanggal harus diisi</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3" placeholder="Deskripsi barang (warna, merk, ciri khusus, dll)"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary" onclick="saveBarang()">Simpan</button>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/2.3.7/js/dataTables.min.js"></script>
<script src="https://cdn.datatables.net/responsive/3.0.3/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
let dataTable;

$(document).ready(function() {
    initializeDataTable();
});

function initializeDataTable() {
    if(dataTable) {
        dataTable.destroy();
    }
    
    dataTable = $('#barangTable').DataTable({
        processing: true,
        serverSide: false,
        ajax: {
            url: '../api/get_barang.php',
            type: 'GET',
            dataSrc: 'data',
            error: function(xhr, error, thrown) {
                console.log('DataTable Error:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'Gagal memuat data',
                    confirmButtonColor: '#d35400'
                });
            }
        },
        columns: [
            { 
                data: 'id',
                className: 'text-center'
            },
            { 
                data: 'nama_barang',
                className: 'fw-medium'
            },
            { data: 'lokasi' },
            { 
                data: 'tanggal_hilang',
                render: function(data) {
                    if(data) {
                        let date = new Date(data);
                        return date.toLocaleDateString('id-ID', {
                            day: 'numeric',
                            month: 'long',
                            year: 'numeric'
                        });
                    }
                    return '-';
                }
            },
            { 
                data: 'deskripsi',
                render: function(data) {
                    if(data && data.length > 50) {
                        return '<span title="' + data + '">' + data.substring(0, 50) + '...</span>';
                    }
                    return data || '-';
                }
            },
            {
                data: 'status',
                render: function(data) {
                    let badgeClass = '';
                    let icon = '';
                    
                    if(data === 'Hilang') {
                        badgeClass = 'status-hilang';
                        icon = '<i class="fas fa-times-circle"></i> ';
                    } else if(data === 'Ditemukan') {
                        badgeClass = 'status-ditemukan';
                        icon = '<i class="fas fa-check-circle"></i> ';
                    } else {
                        badgeClass = 'status-pencarian';
                        icon = '<i class="fas fa-search"></i> ';
                    }
                    
                    return `<span class="status-badge ${badgeClass}">${icon}${data}</span>`;
                },
                className: 'text-center'
            },
            {
                data: null,
                render: function(data) {
                    let statusButtons = '';
                    
                    if(data.status !== 'Ditemukan') {
                        statusButtons += `<button class="btn btn-sm btn-success me-1" onclick="updateStatus(${data.id}, 'Ditemukan')" title="Tandai Ditemukan">
                                            <i class="fas fa-check"></i>
                                        </button>`;
                    }
                    
                    if(data.status !== 'Dalam Pencarian') {
                        statusButtons += `<button class="btn btn-sm btn-warning me-1" onclick="updateStatus(${data.id}, 'Dalam Pencarian')" title="Dalam Pencarian">
                                            <i class="fas fa-search"></i>
                                        </button>`;
                    }
                    
                    statusButtons += `<button class="btn btn-sm btn-danger" onclick="deleteBarang(${data.id})" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>`;
                    
                    return statusButtons;
                },
                className: 'text-center',
                orderable: false
            }
        ],
        responsive: true,
        order: [[0, 'desc']],
        pageLength: 10,
        lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, "Semua"]],
        language: {
            processing: "Memproses...",
            search: "Cari:",
            lengthMenu: "Tampilkan _MENU_ data",
            info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
            infoEmpty: "Tidak ada data",
            infoFiltered: "(difilter dari _MAX_ total data)",
            loadingRecords: "Memuat...",
            zeroRecords: "Data tidak ditemukan",
            emptyTable: "Tidak ada data di tabel",
            paginate: {
                first: "Pertama",
                last: "Terakhir",
                next: "→",
                previous: "←"
            }
        }
    });
}

function showAddBarangModal() {
    $('#modalTitle').text('Tambah Barang Hilang');
    $('#barangForm')[0].reset();
    $('#barang_id').val('');
    $('.is-invalid').removeClass('is-invalid');
    $('#barangModal').modal('show');
}

function saveBarang() {
    // Form validation
    let isValid = true;
    
    let namaBarang = $('#nama_barang').val().trim();
    let lokasi = $('#lokasi').val().trim();
    let tanggal = $('#tanggal_hilang').val();
    let deskripsi = $('#deskripsi').val().trim();
    
    if(namaBarang === '') {
        $('#nama_barang').addClass('is-invalid');
        isValid = false;
    } else {
        $('#nama_barang').removeClass('is-invalid');
    }
    
    if(lokasi === '') {
        $('#lokasi').addClass('is-invalid');
        isValid = false;
    } else {
        $('#lokasi').removeClass('is-invalid');
    }
    
    if(tanggal === '') {
        $('#tanggal_hilang').addClass('is-invalid');
        isValid = false;
    } else {
        $('#tanggal_hilang').removeClass('is-invalid');
    }
    
    if(!isValid) {
        Swal.fire({
            icon: 'error',
            title: 'Validasi Gagal',
            text: 'Mohon isi semua field yang wajib diisi!',
            confirmButtonColor: '#d35400'
        });
        return;
    }
    
    Swal.fire({
        title: 'Menyimpan...',
        text: 'Mohon tunggu',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });
    
    $.ajax({
        url: '../api/save_barang.php',
        type: 'POST',
        data: {
            barang_id: $('#barang_id').val(),
            nama_barang: namaBarang,
            lokasi: lokasi,
            tanggal_hilang: tanggal,
            deskripsi: deskripsi
        },
        dataType: 'json',
        success: function(response) {
            Swal.close();
            if(response.success) {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: response.message,
                    confirmButtonColor: '#d35400',
                    timer: 2000
                });
                $('#barangModal').modal('hide');
                dataTable.ajax.reload(null, false);
                loadStats();
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
                    text: response.message,
                    confirmButtonColor: '#d35400'
                });
            }
        },
        error: function() {
            Swal.close();
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: 'Terjadi kesalahan saat menyimpan data.',
                confirmButtonColor: '#d35400'
            });
        }
    });
}

function editBarang(id) {
    $.ajax({
        url: '../api/get_barang.php',
        type: 'GET',
        data: { id: id },
        dataType: 'json',
        success: function(response) {
            if(response.success) {
                $('#modalTitle').text('Edit Barang Hilang');
                $('#barang_id').val(response.data.id);
                $('#nama_barang').val(response.data.nama_barang);
                $('#lokasi').val(response.data.lokasi);
                $('#tanggal_hilang').val(response.data.tanggal_hilang);
                $('#deskripsi').val(response.data.deskripsi);
                $('#barangModal').modal('show');
            }
        }
    });
}

function updateStatus(id, status) {
    let statusText = status === 'Ditemukan' ? 'Ditemukan' : 'Dalam Pencarian';
    
    Swal.fire({
        title: 'Konfirmasi',
        html: `Apakah Anda yakin ingin mengubah status barang ini menjadi <strong>${statusText}</strong>?`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#d35400',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, ubah!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if(result.isConfirmed) {
            Swal.fire({
                title: 'Memproses...',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            
            $.ajax({
                url: '../api/update_status.php',
                type: 'POST',
                data: { id: id, status: status },
                dataType: 'json',
                success: function(response) {
                    Swal.close();
                    if(response.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil!',
                            text: response.message,
                            confirmButtonColor: '#d35400',
                            timer: 2000
                        });
                        dataTable.ajax.reload(null, false);
                        loadStats();
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal!',
                            text: response.message,
                            confirmButtonColor: '#d35400'
                        });
                    }
                }
            });
        }
    });
}

function deleteBarang(id) {
    Swal.fire({
        title: 'Hapus Data?',
        html: 'Data yang dihapus <strong>tidak dapat dikembalikan</strong>!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#e74c3c',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if(result.isConfirmed) {
            Swal.fire({
                title: 'Menghapus...',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            
            $.ajax({
                url: '../api/delete_barang.php',
                type: 'POST',
                data: { id: id },
                dataType: 'json',
                success: function(response) {
                    Swal.close();
                    if(response.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Terhapus!',
                            text: response.message,
                            confirmButtonColor: '#d35400',
                            timer: 2000
                        });
                        dataTable.ajax.reload(null, false);
                        loadStats();
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal!',
                            text: response.message,
                            confirmButtonColor: '#d35400'
                        });
                    }
                }
            });
        }
    });
}

function loadStats() {
    $.ajax({
        url: '../api/get_stats.php',
        type: 'GET',
        dataType: 'json',
        success: function(response) {
            $('.stats-card').eq(0).find('h3').text(response.totalProducts || 0);
            $('.stats-card').eq(1).find('h3').text(response.hilang || 0);
            $('.stats-card').eq(2).find('h3').text(response.ditemukan || 0);
            $('.stats-card').eq(3).find('h3').text(response.pencarian || 0);
        }
    });
}

function refreshTable() {
    dataTable.ajax.reload(null, false);
    loadStats();
    Swal.fire({
        icon: 'success',
        title: 'Refresh',
        text: 'Data berhasil dimuat ulang',
        toast: true,
        timer: 2000,
        showConfirmButton: false
    });
}
</script>

<?php include '../includes/footer.php'; ?>