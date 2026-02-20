jQuery(document).ready(function($){
    $('#ajax-search-input').on('keyup', function(){
        var query = $(this).val();

        if(query.length > 2){ // 3 টা অক্ষর টাইপ হলে search
            $.ajax({
                url: ajax_object.ajax_url, // wp_localize_script থেকে আসবে
                type: 'POST',
                data: {
                    action: 'ajax_search',
                    keyword: query
                },
                success: function(data){
                    $('#ajax-search-results').html(data);
                },
                error: function(err){
                    console.log('AJAX Error:', err);
                }
            });
        } else {
            $('#ajax-search-results').html('');
        }
    });
});
