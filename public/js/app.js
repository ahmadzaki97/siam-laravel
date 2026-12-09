
$(document).ready(function () {

    // FITUR 1: Pratinjau Nama Mahasiswa
    $('#nama').on('keyup', function () {

        let nama = $(this).val();

        if (nama === '') {
            $('#previewNama').text('-');
        } else {
            $('#previewNama').text(nama);
        }

    });


    // FITUR 2: Mengambil Data Program Studi dengan Ajax
    if ($('#program_studi').length) {

        $.ajax({

            url: '/data-program-studi',
            type: 'GET',
            dataType: 'json',

            success: function (data) {

                $('#program_studi').empty();

                $('#program_studi').append(
                    '<option value="">Pilih Program Studi</option>'
                );

                $.each(data, function (index, prodi) {

                    $('#program_studi').append(
                        $('<option>', {
                            value: prodi,
                            text: prodi
                        })
                    );

                });

            },

            error: function () {

                $('#program_studi').html(
                    '<option value="">Gagal memuat data</option>'
                );

            }

        });

    }


    // FITUR 3: Mencegah Form Terkirim Sementara
    $('#formMahasiswa').on('submit', function (event) {

        event.preventDefault();

        alert('Form berhasil diuji. Fitur penyimpanan akan dibuat pada materi CRUD.');

    });

});
