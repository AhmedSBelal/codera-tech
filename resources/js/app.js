// resources/js/app.js
import './bootstrap';


// Import jQuery first
import jquery from 'jquery';
window.$ = window.jQuery = jquery;

// Import Select2 explicitly
import select2 from 'select2';
select2(window.$); // This explicitly attaches Select2 to jQuery

// Import Summernote
import 'summernote/dist/summernote-lite.min.js';

// Import SweetAlert2
import Swal from 'sweetalert2';
window.Swal = Swal;

// Import CSS
import 'select2/dist/css/select2.min.css';
import 'summernote/dist/summernote-lite.min.css';

// Export the plugins for global access (optional)
window.select2 = select2;
