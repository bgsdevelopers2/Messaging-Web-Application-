function hidePreloaderFallback() {
    var el = document.getElementById('preloader');
    if (el && el.parentNode) {
        el.parentNode.removeChild(el);
    }
}

document.addEventListener('DOMContentLoaded', function() {
    setTimeout(hidePreloaderFallback, 50);
});
window.addEventListener('load', function() {
    hidePreloaderFallback();
});
setTimeout(hidePreloaderFallback, 4000);

function start_loader() {
    if (typeof jQuery === 'undefined') {
        return;
    }
    if (jQuery('#preloader').length === 0) {
        jQuery('body').append('<div id="preloader"><div class="loader-holder"><div></div><div></div><div></div><div></div></div></div>');
    }
    setTimeout(hidePreloaderFallback, 15000);
}

function end_loader() {
    if (typeof jQuery === 'undefined') {
        hidePreloaderFallback();
        return;
    }
    jQuery('#preloader').fadeOut('fast', function() {
        jQuery(this).remove();
    });
}

window.alert_toast = function($msg, $bg, $pos) {
    $msg = $msg || 'Done';
    $bg = $bg || 'success';
    var map = {
        success: 'alert-success',
        error: 'alert-danger',
        danger: 'alert-danger',
        warning: 'alert-warning',
        info: 'alert-info'
    };
    var cls = map[$bg] || 'alert-info';
    var box = document.getElementById('mvogms-toast-container');
    if (!box) {
        box = document.createElement('div');
        box.id = 'mvogms-toast-container';
        box.style.cssText = 'position:fixed;top:16px;right:16px;z-index:100000;max-width:360px;';
        document.body.appendChild(box);
    }
    var item = document.createElement('div');
    item.className = 'alert ' + cls + ' shadow-sm mb-2 py-2 px-3';
    item.textContent = String($msg);
    box.appendChild(item);
    setTimeout(function() {
        if (item.parentNode) {
            item.parentNode.removeChild(item);
        }
    }, 4500);
};

window.update_cart_count = function($count) {
    if ($count > 0 && typeof jQuery !== 'undefined' && jQuery('#cart_count').length > 0) {
        jQuery('#cart_count').text($count);
    }
};

if (typeof jQuery !== 'undefined') {
    if (!jQuery.fn.select2) {
        jQuery.fn.select2 = function() { return this; };
    }
    if (!jQuery.fn.summernote) {
        jQuery.fn.summernote = function() { return this; };
    }

    jQuery(document).ready(function($) {
        $('#login-frm').submit(function(e) {
            e.preventDefault();
            start_loader();
            if ($('.err_msg').length > 0) $('.err_msg').remove();
            $.ajax({
                url: _base_url_ + 'classes/Login.php?f=login',
                method: 'POST',
                data: $(this).serialize(),
                dataType: 'json',
                error: function(err) {
                    console.error(err);
                    var _frm = $('#login-frm');
                    _frm.prepend("<div class='alert alert-danger err_msg'><i class='fa fa-exclamation-triangle'></i> An error occurred</div>");
                    end_loader();
                },
                success: function(resp) {
                    if (resp && resp.status === 'success') {
                        location.replace(_base_url_ + 'admin/');
                    } else {
                        var _frm = $('#login-frm');
                        var _msg = "<div class='alert alert-danger text-white err_msg'><i class='fa fa-exclamation-triangle'></i> Incorrect username or password</div>";
                        _frm.prepend(_msg);
                        _frm.find('input').addClass('is-invalid');
                        $('[name="username"]').focus();
                        end_loader();
                    }
                }
            });
        });

        $('#system-frm').submit(function(e) {
            e.preventDefault();
            start_loader();
            if ($('.err_msg').length > 0) $('.err_msg').remove();
            $.ajax({
                url: _base_url_ + 'classes/SystemSettings.php?f=update_settings',
                data: new FormData($(this)[0]),
                cache: false,
                contentType: false,
                processData: false,
                method: 'POST',
                success: function(resp) {
                    if (resp == 1) {
                        location.reload();
                    } else {
                        $('#msg').html('<div class="alert alert-danger err_msg">An Error occurred</div>');
                        end_loader();
                    }
                },
                error: function() {
                    $('#msg').html('<div class="alert alert-danger err_msg">An Error occurred</div>');
                    end_loader();
                }
            });
        });

        $('.list-group').each(function() {
            if ($(this).find('.list-group-item').length <= 0) {
                $(this).html('');
            }
        });
    });
}
