</div>
<!-- /.wrapper -->

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<!-- Bootstrap -->
<script src="plugins/bootstrap/js/bootstrap.bundle.min.js"></script>

<!-- AdminLTE -->
<script src="dist/js/adminlte.js"></script>

<!-- DataTables -->
<script src="https://cdn.datatables.net/2.1.8/js/dataTables.js"></script>
<script src="https://cdn.datatables.net/2.1.8/js/dataTables.bootstrap5.js"></script>

<!-- Menjalankan DataTables -->
<script>
$(document).ready(function() {
    if ($('#tabel').length) {
        $('#tabel').DataTable();
    }
});

// Menghilangkan preloader
$(window).on('load', function() {
    $('.preloader').fadeOut('slow');
});
</script>

<!-- CKEditor 5 -->
<script src="https://cdn.ckeditor.com/ckeditor5/49.1.0/ckeditor5.umd.js"></script>

<script>
const {
    ClassicEditor,
    Essentials,
    Bold,
    Italic,
    Underline,
    Strikethrough,
    Paragraph,
    Heading,
    Font,
    Link,
    List,
    Alignment,
    BlockQuote,
    Image,
    ImageToolbar,
    ImageUpload,
    ImageInsert
} = CKEDITOR;

const alamatElement = document.querySelector('#alamat-editor');

if (alamatElement) {
    ClassicEditor.create({
        attachTo: alamatElement,

        initialData: alamatElement.dataset.initialData || '',

        // Masukkan license key CKEditor BARU milik kamu.
        // Jangan bagikan license key kepada orang lain.
        licenseKey: 'eyJhbGciOiJFUzI1NiJ9.eyJleHAiOjE4MjcxMDA3OTksImp0aSI6IjA3MTY0YTk5LTYyNWEtNGYwOS1hMjNmLTg0NTc0YmRhMTMwYyIsImxpY2Vuc2VkSG9zdHMiOlsiMTI3LjAuMC4xIiwibG9jYWxob3N0IiwiMTkyLjE2OC4qLioiLCIxMC4qLiouKiIsIjE3Mi4qLiouKiIsIioudGVzdCIsIioubG9jYWxob3N0IiwiKi5sb2NhbCJdLCJ1c2FnZUVuZHBvaW50IjoiaHR0cHM6Ly9wcm94eS1ldmVudC5ja2VkaXRvci5jb20iLCJkaXN0cmlidXRpb25DaGFubmVsIjpbImNsb3VkIiwiZHJ1cGFsIl0sImxpY2Vuc2VUeXBlIjoiZGV2ZWxvcG1lbnQiLCJmZWF0dXJlcyI6WyJEUlVQIiwiRTJQIiwiRTJXIl0sInJlbW92ZUZlYXR1cmVzIjpbIlBCIiwiUkYiLCJTQ0giLCJUQ1AiLCJUTCIsIlRDUiIsIklSIiwiU1VBIiwiQjY0QSIsIkxQIiwiSEUiLCJSRUQiLCJQRk8iLCJXQyIsIkZBUiIsIkJLTSIsIkZQSCIsIk1SRSIsIk1FUiJdLCJ2YyI6IjU0MjllMGM2In0.tn3S6n4VTp5FSrsFohk99NSzfMflZ-NSyDRN3GrdElPzLXK018j8pxGpKwoWqgwA4mnEYv6P3yzrC-Lt5SPYwQ',

        plugins: [
            Essentials,
            Bold,
            Italic,
            Underline,
            Strikethrough,
            Paragraph,
            Heading,
            Font,
            Link,
            List,
            Alignment,
            BlockQuote,
            Image,
            ImageToolbar,
            ImageUpload,
            ImageInsert
        ],

        toolbar: [
            'undo',
            'redo',
            '|',
            'heading',
            '|',
            'fontSize',
            'fontFamily',
            'fontColor',
            'fontBackgroundColor',
            '|',
            'bold',
            'italic',
            'underline',
            'strikethrough',
            '|',
            'link',
            'uploadImage',
            'bulletedList',
            'numberedList',
            '|',
            'alignment',
            'blockQuote'
        ],

        image: {
            toolbar: [
                'imageTextAlternative',
                'toggleImageCaption'
            ]
        },

        root: {
            placeholder: 'Masukkan alamat siswa...'
        }
    })

    .then(editor => {

        // Pengaturan upload gambar
        const fileRepository = editor.plugins.get('FileRepository');

        fileRepository.createUploadAdapter = loader => {

            return {
                upload: () => {
                    return loader.file.then(file => {

                        const data = new FormData();
                        data.append('upload', file);

                        return fetch('upload-image.php', {
                            method: 'POST',
                            body: data
                        })

                        .then(response => {
                            if (!response.ok) {
                                throw new Error('Upload gambar gagal.');
                            }

                            return response.json();
                        })

                        .then(result => {
                            if (!result.url) {
                                throw new Error(
                                    result.error || 'Gambar gagal diunggah.'
                                );
                            }

                            return {
                                default: result.url
                            };
                        });
                    });
                },

                abort: () => {}
            };
        };

        // Menyimpan isi alamat ke textarea
        const form = document.querySelector('#form-tambah-siswa');

        if (form) {
            form.addEventListener('submit', function(event) {

                const isiAlamat = editor.getData();
                const alamatInput = document.querySelector('#alamat');

                alamatInput.value = isiAlamat;

                if (!isiAlamat.trim()) {
                    alert('Alamat harus diisi!');
                    event.preventDefault();
                }
            });
        }

    })

    .catch(error => {
        console.error(error);
    });
}
</script>

</body>
</html>