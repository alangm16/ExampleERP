// Ajax Form Handler
$(document).ready(function()
{
    $('form[data-ajax="true"]').on('submit', function(e)
    {
        e.preventDefault();
        
        var form = $(this);
        var url = form.attr('action');
        var method = form.attr('method') || 'POST';
        var data = form.serialize();
        
        $.ajax({
            url: url,
            method: method,
            data: data,
            success: function(response)
            {
                if(typeof response === 'string')
                {
                    response = JSON.parse(response);
                }
                
                if(response.response === 'success')
                {
                    if(response.message)
                    {
                        toastr.success(response.message);
                    }
                    if(response.redirect)
                    {
                        window.location.href = response.redirect;
                    }
                }
                else
                {
                    if(response.message)
                    {
                        toastr.error(response.message);
                    }
                }
            },
            error: function(xhr, status, error)
            {
                toastr.error('Error al procesar la solicitud');
            }
        });
    });
});
