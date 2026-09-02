<!-- jQuery -->
<script src="{{ asset('assets-admin/plugins/jquery/jquery.min.js') }}"></script>
<!-- Bootstrap -->
<script src="{{ asset('assets-admin/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<!-- overlayScrollbars -->
<script src="{{ asset('assets-admin/plugins/select2/js/select2.full.min.js') }}"></script>

<!-- OPTIONAL SCRIPTS -->
<script src="{{ asset('assets-admin/dist/js/demo.js') }}"></script>

<!-- PAGE PLUGINS -->
<script src="{{ asset('assets-admin/plugins/summernote/summernote-bs4.min.js') }}"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.8.0/js/bootstrap-datepicker.min.js"></script>


<script src="{{ asset('assets-admin/plugins/datatables/jquery.dataTables.js') }}"></script>
<script src="{{ asset('assets-admin/plugins/datatables-bs4/js/dataTables.bootstrap4.js') }}"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.18/summernote-bs4.min.js"></script>
<!-- AdminLTE App -->
<script src="{{ asset('assets-admin/dist/js/adminlte.js') }}"></script>
<!-- Toastr -->
<script src="{{ asset('assets-admin/plugins/toastr/toastr.min.js') }}"></script>
<script>
    $(document).ready(function() {
        $('.summernote').summernote({
            height: 200,
            toolbar: [
                ['style', ['style']], // H1, H2 etc
                ['font', ['bold', 'italic', 'underline', 'strikethrough', 'clear']],
                ['fontname', ['fontname']], // Font family
                ['fontsize', ['fontsize']], // Font size
                ['color', ['color']], // Text color
                ['para', ['ul', 'ol', 'paragraph']],
                ['height', ['height']], // Line height
                ['table', ['table']],
                ['insert', ['link', 'picture']],
                ['view', ['codeview']]
            ],

            fontNames: [
                'Arial',
                'Arial Black',
                'Comic Sans MS',
                'Courier New',
                'Helvetica',
                'Impact',
                'Tahoma',
                'Times New Roman',
                'Verdana'
            ],

            fontSizes: [
                '8', '9', '10', '11', '12', '14', '16', '18', '20', '24', '28', '32', '36'
            ],

            callbacks: {
                onChange: function(contents) {
                    // Normalize empty content
                    if (contents.trim() === '<br>' || contents.trim() === '<p><br></p>') {
                        $(this).summernote('code', '');
                    }
                }
            }
        });
        $('.select2').select2({
            theme: 'bootstrap4'
        });
    });
</script>
