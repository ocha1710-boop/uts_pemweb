@extends('masterlayout')

@section('content')
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        Biodata berhasil diperbarui.
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>

    <div class="row row-cols-1 row-cols-md-3 g-4">

        <div class="col">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body d-flex align-items-center justify-content-center">
                    <button type="button" aria-label="Tambah biodata"
                        class="btn btn-success rounded-circle d-flex align-items-center justify-content-center p-0"
                        style="width:7rem; height:7rem; font-size:4rem; line-height:1;">+</button>
                </div>
            </div>
        </div>

        <div class="col">
            <x-ui.card foto="https://i.pinimg.com/1200x/2e/8a/c6/2e8ac6b5c79fe951773a4817d0d6a6d7.jpg" nama="Benito Suamiku"
                deskripsi="12.11.5866 merupakan master dari uts ini dengan tugas membuat front-end dan mengirimkannya ke grup" />
        </div>

        <div class="col">
            <x-ui.card foto="https://www.tvinsider.com/wp-content/uploads/2024/03/golden-boy-theo-james-1014x674.jpg"
                nama="Theo James Suamiku"
                deskripsi="dengan NIM 12.11.6018 merupakan pegawai dan mempunyai tugas mengerjakan back-end pada UTS ini" />
        </div>

    </div>
@endsection
