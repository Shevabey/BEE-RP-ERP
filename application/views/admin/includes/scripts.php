<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php include_once(APPPATH . 'views/admin/includes/helpers_bottom.php'); ?>

<?php hooks()->do_action('before_js_scripts_render'); ?>

<?php echo app_compile_scripts();

/**
 * Global function for custom field of type hyperlink
 */
echo get_custom_fields_hyperlink_js_function(); ?>
<?php
/**
 * Check for any alerts stored in session
 */
app_js_alerts();
?>
<?php
/**
 * Check pusher real time notifications
 */
if (get_option('pusher_realtime_notifications') == 1) { ?>
    <script type="text/javascript">
        $(function () {
            // Enable pusher logging - don't include this in production
            // Pusher.logToConsole = true;
            <?php $pusher_options = hooks()->apply_filters('pusher_options', [['disableStats' => true]]);
            if (!isset($pusher_options['cluster']) && get_option('pusher_cluster') != '') {
                $pusher_options['cluster'] = get_option('pusher_cluster');
            }
            ?>
            var pusher_options = <?php echo json_encode($pusher_options); ?>;
            var pusher = new Pusher("<?php echo get_option('pusher_app_key'); ?>", pusher_options);
            var channel = pusher.subscribe('notifications-channel-<?php echo get_staff_user_id(); ?>');
            channel.bind('notification', function (data) {
                fetch_notifications();
            });
        });


    </script>
<?php } ?>
<?php app_admin_footer(); ?>
<script>
    function handle_expense_approval(event, type, id) {
        event.preventDefault();

        const currentUrl = window.location.href;

        let label = 'Reason for Approval'
        let url = admin_url + 'expenses/accept_expense_approval/' + id
        let status = 1

        if (type != 'accept') {
            label = 'Reason for Rejection'
            url = admin_url + 'expenses/reject_expense_approval/' + id
            status = 2
        }

        const approval_note = document.querySelector('#expense-approval-note-id-' + id)
        const approval_btn = document.querySelector('#expense-approval-btn-id-' + id)

        approval_btn.style.display = 'none'

        approval_note.innerHTML = `<form action="${url}" method="POST" class="form-group" style="padding: 0 12px">
                                        <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" 
                                        value="<?= $this->security->get_csrf_hash(); ?>">
                                        
                                        <label for="approve_note" class="control-label">${label}</label>
                                        <textarea class="form-control" name="approve_note" id="approve_note" onclick="event.preventDefault()"></textarea>
                                        <input type="hidden" name="current_url" value="${currentUrl}"></input>

                                        <div style="margin-top: 12px">
                                            <button type="submit" class="btn btn-primary">Confirm</button>
                                            <button type="button" class="btn btn-secondary"
                                                onclick="cancel_expense_approval(event, ${id})">Cancel</button>
                                        </div>
                                    </form>`
        console.log("tes");
    }

    function cancel_expense_approval(event, id) {
        event.preventDefault();

        const approval_note = document.querySelector('#expense-approval-note-id-' + id)
        const approval_btn = document.querySelector('#expense-approval-btn-id-' + id)

        approval_btn.style.display = 'block'
        approval_note.innerHTML = ''
    }

    function handle_expense_approval2(event, type, id) {
        event.preventDefault();

        const currentUrl = window.location.href;

        let label = 'Reason for Approval'
        let url = admin_url + 'expenses/accept_expense_approval/' + id
        let status = 1

        if (type != 'accept') {
            label = 'Reason for Rejection'
            url = admin_url + 'expenses/reject_expense_approval/' + id
            status = 2
        }

        const approval_note = document.querySelector('#expense-approval-note-id2-' + id)
        const approval_btn = document.querySelector('#expense-approval-btn-id2-' + id)

        approval_btn.style.display = 'none'

        approval_note.innerHTML = `<form action="${url}" method="POST" class="form-group" style="margi-top: 16px">
                                        <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" 
                                        value="<?= $this->security->get_csrf_hash(); ?>">

                                        <label for="approve_note" class="control-label">${label}</label>
                                        <textarea class="form-control" name="approve_note" id="approve_note" onclick="event.preventDefault()"></textarea>
                                        <input type="hidden" name="current_url" value="${currentUrl}"></input>

                                        <div style="margin-top: 12px">
                                            <button type="submit" class="btn btn-primary">Confirm</button>
                                            <button type="button" class="btn btn-secondary"
                                                onclick="cancel_expense_approval2(event, ${id})">Cancel</button>
                                        </div>
                                    </form>`
        console.log("tes");
    }

    function cancel_expense_approval2(event, id) {
        event.preventDefault();

        const approval_note = document.querySelector('#expense-approval-note-id2-' + id)
        const approval_btn = document.querySelector('#expense-approval-btn-id2-' + id)

        approval_btn.style.display = 'block'
        approval_note.innerHTML = ''
    }

    function my_load_small_table_item(id, selector, input_name, url, table, expense_status = '') {
        var _tmpID = $('input[name="' + input_name + '"]').val();
        // Check if id passed from url, hash is prioritized becuase is last
        if (_tmpID !== "" && !window.location.hash) {
            id = _tmpID;
            // Clear the current id value in case user click on the left sidebar credit_note_ids
            $('input[name="' + input_name + '"]').val("");
        } else {
            // check first if hash exists and not id is passed, becuase id is prioritized
            if (window.location.hash && !id) {
                id = window.location.hash.substring(1); //Puts hash in variable, and removes the # character
            }
        }
        if (typeof id == "undefined" || id === "") {
            return;
        }
        destroy_dynamic_scripts_in_element($(selector));
        if (!$("body").hasClass("small-table")) {
            toggle_small_view(table, selector);
        }
        $('input[name="' + input_name + '"]').val(id);
        do_hash_helper(id);

        if (expense_status != '') {
            $(selector).load(admin_url + url + "/" + id + "?status=" + expense_status);
        } else {
            $(selector).load(admin_url + url + "/" + id);
        }

        $("html, body").animate(
            {
                scrollTop: $(selector).offset().top + (is_mobile() ? 150 : 0),
            },
            600
        );
    }

    function my_init_expense(id) {
        const pathname = window.location.pathname.split('/');
        const approve_status = pathname.includes('approved') ? 'approved' : pathname.includes('requested') ? 'requested' : pathname.includes('rejected') ? 'rejected' : '';
        my_load_small_table_item(
            id,
            "#expense",
            "expenseid",
            "expenses/get_expense_data_ajax",
            ".table-expenses",
            approve_status
        );
    }

    const project_expense_table = $('.table-my-project-expenses');

    if (project_expense_table.length > 0) {
        const pathname = window.location.pathname.split('/');
        let approve_status = window.location.href.split('=')[1];
        const project_id = pathname[pathname.length - 1];

        if (approve_status == 'expenses_requested') {
            approve_status = 0
        } else if (approve_status == 'expenses_accepted') {
            approve_status = 1
        } else if (approve_status == 'expenses_rejected') {
            approve_status = 2
        }

        initDataTable(
            ".table-my-project-expenses",
            admin_url + "projects/expenses/" + project_id + "/" + approve_status,
            "undefined",
            "undefined",
            {},
            [5, "desc"]
        );
    }
</script>