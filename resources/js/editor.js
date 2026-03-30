import ClassicEditor from '@ckeditor/ckeditor5-build-classic';

// wysiwyg
window.ClassicEditor = ClassicEditor;

window.addEventListener("DOMContentLoaded", function () {

    ClassicEditor
        .create(document.querySelector('#editor'))
        .catch(error => {
            console.error(error);
        });

});