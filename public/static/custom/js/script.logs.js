function loadResults(){
    var table = $('#issue-logs-table');
    var default_tpl = _.template($('#all_logs_display').html());

    ajaxHelper.request({
        url : config.path.ajax + "/issue-log",
        loading : table,
        success : function(data){
            if($.isEmptyObject(data)){
                table.html('<tr><td colspan="99">No Logs</td></tr>');
            } else {
                table.html('');

                for(var log in data){
                    table.append(default_tpl(data[log]));
                }
            }
        }
    });
}

function issueBook(bookID, studentID, selectedForm){
    ajaxHelper.request({
        type : 'POST',
        url : config.path.ajax + '/issue-log',
        data : {
            data : {
                bookID : bookID,
                studentID : studentID
            }
        },
        loading : selectedForm,
        alertTarget : selectedForm,
        success: function(data) {
            ajaxHelper.showAlert(selectedForm, 'success', data);
        }
    });
}

function returnBook(bookID, selectedForm){
    ajaxHelper.request({
        type : 'POST',
        url : config.path.ajax + '/issue-log/' + bookID + '/return',
        loading : selectedForm,
        alertTarget : selectedForm,
        success: function(data) {
            ajaxHelper.showAlert(selectedForm, 'success', data);
        }
    });
}

$(document).ready(function(){
    $(document).on("click","#issuebook",function(){
        var selectedForm = $(this).parents('form'),
            studentID = selectedForm.find("input[data-form-field~=student-issue-id]").val(),
            bookID = selectedForm.find("input[data-form-field~=book-issue-id]").val();
        
        if(studentID == "" || bookID == ""){
            ajaxHelper.showAlert(selectedForm, 'danger', "Invalid Data");
        } else {
            issueBook(bookID, studentID, selectedForm);
        }
    });

    $(document).on("click","#returnbook",function(){
        var selectedForm = $(this).parents('form'),
            bookID = selectedForm.find("input[data-form-field~=book-issue-id]").val();
        
        if(bookID == ""){
            ajaxHelper.showAlert(selectedForm, 'danger', "Invalid Data");
        } else {
            returnBook(bookID, selectedForm);
        }
    });
    
    loadResults();

});