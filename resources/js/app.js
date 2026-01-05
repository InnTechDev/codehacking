import './bootstrap';

import './libs/jquery';
import './libs/sb-admin-2';
import './libs/bootstrap';
import './libs/bootstrap.min';
import './libs/metisMenu';
import './libs/scripts';

 $(document).ready(function() {
        $('.delete-user').click(function(e) {
            e.preventDefault();
            $('#delete-user').trigger('submit');
        })
})

