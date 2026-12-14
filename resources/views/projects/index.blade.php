@extends('tablar::page')

@section('content')
    <style>
        /* ---------- Card & header (sama dengan customers) ---------- */
        .stat-card { border: 1px solid #eef0f4; border-radius: 14px; box-shadow: 0 1px 2px rgba(16,24,40,.04); }

        /* ---------- Warna pill & avatar (rotasi 5 warna) ---------- */
        .pill { display: inline-block; padding: 3px 12px; border-radius: 999px; font-size: .75rem; font-weight: 600; }
        .pill.c-0 { color: #175cd3; background: #eff8ff; }
        .pill.c-1 { color: #027a48; background: #d1fadf; }
        .pill.c-2 { color: #b54708; background: #fffaeb; }
        .pill.c-3 { color: #c01048; background: #ffe4e8; }
        .pill.c-4 { color: #6941c6; background: #f4ebff; }
        .pill.c-n { color: #667085; background: #f2f4f7; }

        .proj-avatar { width: 38px; height: 38px; border-radius: 10px; display: inline-flex; align-items: center; justify-content: center; font-size: .78rem; font-weight: 700; flex-shrink: 0; }
        .proj-avatar.c-0 { background: #e0eaff; color: #3538cd; }
        .proj-avatar.c-1 { background: #d1fadf; color: #027a48; }
        .proj-avatar.c-2 { background: #fef0c7; color: #b54708; }
        .proj-avatar.c-3 { background: #ffe4e8; color: #c01048; }
        .proj-avatar.c-4 { background: #f4ebff; color: #6941c6; }

        /* ---------- Tabel ---------- */
        #tableProjects thead th { background: #f9fafb; font-size: .72rem; text-transform: none; letter-spacing: 0; color: #667085; font-weight: 600; border-bottom: 1px solid #eaecf0; }
        #tableProjects tbody td { padding-top: 14px; padding-bottom: 14px; border-bottom: 1px solid #f2f4f7; }
        #tableProjects tbody tr:hover { background: #fafbff; }

        .proj-name  { font-weight: 600; color: #101828; text-decoration: none; display: block; max-width: 280px; overflow: hidden; text-overflow: ellipsis; }
        .proj-name:hover { color: #4f46e5; }
        .proj-sub   { font-size: .75rem; color: #98a2b3; }
        .proj-main  { font-weight: 600; color: #101828; }
        .proj-loc   { display: block; max-width: 220px; overflow: hidden; text-overflow: ellipsis; color: #475467; }
        .proj-url   { color: #98a2b3; margin-left: 4px; }
        .proj-url:hover { color: #4f46e5; }

        /* DataTables */
        .dt-container .dt-search input { border-radius: 999px; padding-left: 14px; min-width: 240px; }
        .dt-container .dt-paging .dt-paging-button.current { background: #4f46e5 !important; color: #fff !important; border-color: #4f46e5 !important; border-radius: 8px; }
    </style>

    <!-- Page header -->
    <div class="page-header d-print-none">
        <div class="container-xl">
            <div class="row g-2 align-items-center">
                <div class="col">
                    <h2>Proyek</h2>
                    <div class="text-secondary small">Semua data proyek dalam satu tempat.</div>
                </div>
                <div class="col-12 col-md-auto ms-auto d-print-none">
                    @can('tambah data proyek')
                        <a href="{{ route('projects.create') }}" class="btn btn-dark">
                            <i class="ti ti-plus me-1"></i> Tambah Data Proyek
                        </a>
                    @endcan
                </div>
            </div>
        </div>
    </div>

    <!-- Page body -->
    <div class="page-body">
        <div class="container-xl">
            <div class="card stat-card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="tableProjects" class="table table-vcenter text-nowrap w-100">
                            <thead>
                                <tr>
                                    <th width="5%">No</th>
                                    <th>Proyek</th>
                                    <th>Customer</th>
                                    <th>Tanggal</th>
                                    <th>Lokasi</th>
                                    <th>Tahapan</th>
                                    <th width="15%" class="text-end">Aksi</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @can('tambah data proyek')
        <a href="{{ route('projects.create') }}" class="mobile-fab d-md-none">
            <i class="ti ti-plus" style="font-size:26px"></i>
        </a>
    @endcan
@endsection

@push('js')
    <script>
        $(function () {
            // ===== Helper =====
            const esc  = s => $('<div>').text(s ?? '').html();
            const text = html => $('<div>').html(html ?? '').text().trim();          // buang tag HTML dari server
            const hash = s => { let h = 0; for (const ch of String(s)) h = (h * 31 + ch.charCodeAt(0)) >>> 0; return h % 5; };
            const initials = s => (s || '?').split(/\s+/).filter(Boolean).slice(0, 2).map(w => w[0]).join('').toUpperCase();
            const BULAN = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];

            // Terima "dd/mm/yyyy" atau "yyyy-mm-dd"
            function parseDate(str) {
                const s = text(str);
                let m = s.match(/(\d{2})\/(\d{2})\/(\d{4})/);
                if (m) return new Date(+m[3], +m[2] - 1, +m[1]);
                m = s.match(/(\d{4})-(\d{2})-(\d{2})/);
                if (m) return new Date(+m[1], +m[2] - 1, +m[3]);
                return null;
            }
            function relative(d) {
                const today = new Date(); today.setHours(0, 0, 0, 0);
                const diff = Math.round((today - d) / 86400000);
                const abs = Math.abs(diff), suffix = diff >= 0 ? 'yang lalu' : 'lagi';
                if (abs === 0) return 'Hari ini';
                if (abs < 7)   return `${abs} hari ${suffix}`;
                if (abs < 30)  return `${Math.floor(abs / 7)} minggu ${suffix}`;
                if (abs < 365) return `${Math.floor(abs / 30)} bulan ${suffix}`;
                return `${Math.floor(abs / 365)} tahun ${suffix}`;
            }

            // ===== DataTable =====
            const table = $('#tableProjects').DataTable({
                scrollX: true,
                serverSide: true,
                processing: true,
                responsive: false,
                ajax: '{{ route("projects.index") }}',
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },

                    // Proyek: avatar + nama (link) + jenis proyek
                    {
                        data: 'project_name', name: 'project_name',
                        render: function (data, type, row) {
                            if (type !== 'display') return text(data);
                            const $a    = $('<div>').html(data).find('a').first();
                            const name  = text(data);
                            const href  = $a.attr('href');
                            const ptype = text(row.project_type);
                            const url   = text(row.base_url);
                            const title = href
                                ? `<a href="${esc(href)}" class="proj-name" title="${esc(name)}">${esc(name)}</a>`
                                : `<span class="proj-name" title="${esc(name)}">${esc(name)}</span>`;
                            const link = /^https?:\/\//i.test(url)
                                ? `<a href="${esc(url)}" target="_blank" rel="noopener" class="proj-url" title="${esc(url)}"><i class="ti ti-external-link"></i></a>` : '';
                            return `
                                <div class="d-flex align-items-center gap-3">
                                    <span class="proj-avatar c-${hash(name)}">${esc(initials(name))}</span>
                                    <div style="min-width:0">
                                        <div class="d-flex align-items-center">${title}${link}</div>
                                        ${ptype ? `<span class="pill c-${hash(ptype)} mt-1" style="padding:1px 10px;font-size:.7rem">${esc(ptype)}</span>` : ''}
                                    </div>
                                </div>`;
                        }
                    },

                    // Customer + karyawan di baris kedua
                    {
                        data: 'customer', name: 'customer.user.fullname',
                        render: function (data, type, row) {
                            if (type !== 'display') return text(data);
                            const emp = text(row.employee);
                            return `<div class="proj-main">${esc(text(data)) || '-'}</div>
                                    <div class="proj-sub"><i class="ti ti-user-cog"></i> ${esc(emp) || '-'}</div>`;
                        }
                    },

                    // Tanggal: relatif + tanggal kecil
                    {
                        data: 'start_date', name: 'start_date',
                        render: function (data, type) {
                            const d = parseDate(data);
                            if (type !== 'display' || !d) return text(data);
                            const full = `${String(d.getDate()).padStart(2, '0')} ${BULAN[d.getMonth()]} ${d.getFullYear()}`;
                            return `<div>${relative(d)}</div><div class="proj-sub">${full}</div>`;
                        }
                    },

                    // Lokasi (dipotong ellipsis)
                    {
                        data: 'project_location', name: 'project_location',
                        render: function (data, type) {
                            if (type !== 'display' || !data) return data || '-';
                            const s = text(data);
                            return `<span class="proj-loc" title="${esc(s)}">${esc(s)}</span>`;
                        }
                    },

                    // Tahapan sebagai pill lembut
                    {
                        data: 'current_level', name: 'current_level',
                        render: function (data, type) {
                            const s = text(data);
                            if (type !== 'display') return s;
                            return s ? `<span class="pill c-${hash(s)}">${esc(s)}</span>` : '<span class="pill c-n">-</span>';
                        }
                    },

                    { data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-end' }
                ],
                language: {
                    search: "",
                    searchPlaceholder: "Cari proyek...",
                    lengthMenu: "Tampilkan _MENU_ data",
                    info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
                    infoEmpty: "Tidak ada data",
                    infoFiltered: "(difilter dari _MAX_ total data)",
                    zeroRecords: "Data tidak ditemukan",
                    paginate: { first: "Awal", last: "Akhir", next: "›", previous: "‹" }
                },
                initComplete: function () {
                    $('.dt-search input').removeClass('form-control-sm').addClass('form-control');
                }
            });

            // Hapus proyek
            $('#tableProjects').on('click', '.delete-projects', function () {
                const projectId = $(this).data('id');

                Swal.fire({
                    title: 'Yakin ingin menghapus?',
                    text: "Data akan hilang secara permanen.",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, hapus!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (!result.isConfirmed) return;

                    $.ajax({
                        url: `/projects/${projectId}`,
                        method: 'DELETE',
                        data: { _token: '{{ csrf_token() }}' },
                        success: function (response) {
                            if (response.status === 'success') {
                                Swal.fire({ icon: 'success', title: 'Berhasil!', text: 'Data Proyek telah dihapus.', timer: 2000, showConfirmButton: false });
                                table.ajax.reload(null, false);
                            } else {
                                Swal.fire('Gagal', response.message || 'Tidak bisa menghapus data.', 'error');
                            }
                        },
                        error: function () {
                            Swal.fire('Error', 'Terjadi kesalahan saat menghapus.', 'error');
                        }
                    });
                });
            });
        });
    </script>

    @if (session('success'))
        <script>
            Swal.fire({ icon: 'success', title: 'Sukses!', text: '{{ session('success') }}', timer: 2000, showConfirmButton: false });
        </script>
    @endif
@endpush