import './bootstrap';
 import './libs/jquery';
 //import $ from 'jquery';
import './libs/sb-admin-2';
import './libs/bootstrap';
import './libs/bootstrap.min';
import './libs/metisMenu';
import './libs/scripts';

// import $ from 'jquery';
 window.$ = window.jQuery = $;

import toastr from 'toastr';
import 'toastr/build/toastr.min.css';


window.toastr = toastr;

toastr.options = {
    closeButton: true,
    progressBar: true,
    positionClass: "toast-top-center",
    timeOut: 4000,
};

document.addEventListener('DOMContentLoaded', () => {
    const success = document.querySelector('meta[name="toast-success"]');
    if (success) toastr.success(success.content);

    const error = document.querySelector('meta[name="toast-error"]');
    if (error) toastr.error(error.content);

    const info = document.querySelector('meta[name="toast-info"]');
    if (info) toastr.info(info.content);

    const warning = document.querySelector('meta[name="toast-warning"]');
    if (warning) toastr.warning(warning.content);
});

$(document).ready(function() {

    for (let i = 0; i < $('.number-of-replies').length; i++) {
        // const element = array[index];
        $('.comment-replies-toggle-'+[i]).click(function() {
            $('.comment-replies-'+[i]).slideToggle();
        })
    }
   
})











 $(document).ready(function() {
        $('.delete-user').click(function(e) {
            e.preventDefault();
            $('#delete-user').trigger('submit');
        })
})

 $(document).ready(function() {
        $('.delete-post').click(function(e) {
            e.preventDefault();
            $('#delete-post').trigger('submit');
        })
})


