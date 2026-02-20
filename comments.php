<?php if ( post_password_required() ) return; ?>

<div class="col-12">

    <div class="blog-comments">
        <h2>All Comments (<?php echo get_comments_number(); ?>)</h2>

        <div class="comments-body">
            <?php
            wp_list_comments(array(
                'style'      => 'div',
                'short_ping' => true,
            ));
            ?>
        </div>
    </div>

</div>

<div class="col-12">
    <div class="comments-form">
        <h2>Leave Comments</h2>

        <?php
        comment_form(array(

            'class_form' => 'form row',
            'title_reply' => '',
            'comment_notes_before' => '',
            'comment_notes_after'  => '',
            'format' => 'html5',

            'fields' => array(

                'author' =>
                '<div class="col-lg-4 col-md-4 col-12">
                    <div class="form-group">
                        <i class="fa fa-user"></i>
                        <input id="author" name="author" type="text" class="form-control" placeholder="Your Name" required />
                    </div>
                </div>',

                'email' =>
                '<div class="col-lg-4 col-md-4 col-12">
                    <div class="form-group">
                        <i class="fa fa-envelope"></i>
                        <input id="email" name="email" type="email" class="form-control" placeholder="Your Email" required />
                    </div>
                </div>',
            ),

            'comment_field' =>
                '<div class="col-12">
                    <div class="form-group message">
                        <i class="fa fa-pencil"></i>
                        <textarea id="comment" name="comment" class="form-control" rows="7" placeholder="Type Your Message Here" required></textarea>
                    </div>
                </div>',

            'submit_button' =>
                '<div class="col-12">
                    <div class="form-group button">
                        <button name="%1$s" type="submit" id="%2$s" class="%3$s btn primary">
                            <i class="fa fa-send"></i> Submit Comment
                        </button>
                    </div>
                </div>',

        ));
        ?>

    </div>
</div>