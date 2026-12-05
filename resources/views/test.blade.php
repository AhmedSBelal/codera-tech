<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test jQuery Plugins</title>
    @vite(['resources/js/app.js', 'resources/css/app.css'])
</head>
<body class="p-5">
    <h2 class="mb-4">Test jQuery, Select2, Summernote, SweetAlert2</h2>
    
    <!-- Select2 Example -->
    <label for="country">Select2 Example:</label>
    <select id="country" class="select2 w-50" multiple>
        <option value="egypt">Egypt</option>
        <option value="ksa">Saudi Arabia</option>
        <option value="uae">UAE</option>
        <option value="usa">USA</option>
    </select>
    <hr class="my-4">
    
    <!-- Summernote Example -->
    <label for="editor">Summernote Example:</label>
    <textarea id="editor" class="summernote"></textarea>
    <hr class="my-4">
    
    <!-- SweetAlert2 Example -->
    <button id="alertBtn" class="btn btn-primary">Show SweetAlert</button>

    @php
        use App\Models\Group;
        dd(Group::all()); 
    @endphp

    <script>
        // Wait for the DOM and all dependencies to be fully loaded
        document.addEventListener('DOMContentLoaded', function() {
            // Small delay to ensure all scripts are loaded
            setTimeout(function() {
                // Check if all required libraries are available
                if (typeof $ === 'undefined') {
                    console.error('jQuery is not loaded');
                    return;
                }
                
                if (typeof $.fn.select2 === 'undefined') {
                    console.error('Select2 is not loaded');
                    return;
                }
                
                if (typeof $.fn.summernote === 'undefined') {
                    console.error('Summernote is not loaded');
                    return;
                }
                
                if (typeof Swal === 'undefined') {
                    console.error('SweetAlert2 is not loaded');
                    return;
                }
                
                console.log('All libraries loaded successfully');
                
                // Initialize Select2
                $('.select2').select2({
                    placeholder: "اختر دولة",
                    allowClear: true
                });
                
                // Initialize Summernote
                $('.summernote').summernote({
                    height: 200,
                    placeholder: 'اكتب هنا...',
                    toolbar: [
                        ['style', ['style']],
                        ['font', ['bold', 'underline', 'clear']],
                        ['color', ['color']],
                        ['para', ['ul', 'ol', 'paragraph']],
                        ['table', ['table']],
                        ['insert', ['link', 'picture', 'video']],
                        ['view', ['fullscreen', 'codeview', 'help']]
                    ]
                });
                
                // Initialize SweetAlert2
                $('#alertBtn').on('click', function () {
                    Swal.fire({
                        title: 'تم التجربة بنجاح 🎉',
                        text: 'كل المكتبات شغالة تمام',
                        icon: 'success',
                        confirmButtonText: 'تمام'
                    });
                });
                
            }, 100); // 100ms delay to ensure everything is loaded
        });
    </script>
</body>
</html>