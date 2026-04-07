$(document).ready(function() {

    let currentSort = "id";
    let currentOrder = "DESC";

    loadData();

    function loadData(search = "") {
        $.ajax({
            url: "fetch.php",
            type: "GET",
            data: { 
                search: search,
                sort: currentSort,
                order: currentOrder
            },
            success: function(response) {
                let data = JSON.parse(response);
                $("#tableData").html(data.table);
                $("#totalCount").text(data.count);
            }
        });
    }

    // TOAST
    function showToast(msg, type="success"){
        let bg = type==="success"?"bg-success":"bg-danger";

        let t = `<div class="toast text-white ${bg} mb-2">
                    <div class="d-flex">
                        <div class="toast-body">${msg}</div>
                        <button class="btn-close btn-close-white" data-bs-dismiss="toast"></button>
                    </div>
                </div>`;

        $("#toastBox").append(t);
        let el = $("#toastBox .toast").last()[0];
        new bootstrap.Toast(el).show();
        setTimeout(()=>$(el).remove(),3000);
    }

    // VALIDATION
    function validateName(n){ return /^[A-Za-z ]+$/.test(n); }
    function validateEmail(e){ return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(e); }

    function validateForm(n,e,p){
        if(!n||!e||!p){ showToast("All fields required","error"); return false;}
        if(!validateName(n)){ showToast("Invalid name","error"); return false;}
        if(!validateEmail(e)){ showToast("Invalid email","error"); return false;}
        return true;
    }

    // ADD
    $("#addStudent").click(function(){
        let n=$("#name").val().trim();
        let e=$("#email").val().trim();
        let p=$("#phone").val().trim();

        if(!validateForm(n,e,p)) return;

        $.post("insert.php",{name:n,email:e,phone:p},function(res){
            if(res=="1"){
                loadData();
                $("#name,#email,#phone").val("");
                showToast("Student added");
            }
        });
    });

    // DELETE
    $(document).on("click",".deleteBtn",function(){
        if(confirm("Delete?")){
            $.post("delete.php",{id:$(this).data("id")},function(res){
                if(res=="1"){ loadData(); showToast("Student deleted"); }
            });
        }
    });

    // EDIT
    $(document).on("click",".editBtn",function(){
        $("#editId").val($(this).data("id"));
        $("#editName").val($(this).data("name"));
        $("#editEmail").val($(this).data("email"));
        $("#editPhone").val($(this).data("phone"));
        $("#editModal").modal("show");
    });

    // UPDATE
    $("#updateStudent").click(function(){
        let n=$("#editName").val().trim();
        let e=$("#editEmail").val().trim();
        let p=$("#editPhone").val().trim();

        if(!validateForm(n,e,p)) return;

        $.post("update.php",{id:$("#editId").val(),name:n,email:e,phone:p},function(res){
            $("#editModal").modal("hide");
            if(res=="1"){ loadData(); showToast("Student updated"); }
        });
    });

    // SEARCH
    $("#search").keyup(function(){
        loadData($(this).val());
    });

    // SORTING
    $(".sortable").click(function(){
        let column = $(this).data("column");

        if(currentSort === column){
            currentOrder = currentOrder === "ASC" ? "DESC" : "ASC";
        } else {
            currentSort = column;
            currentOrder = "ASC";
        }

        loadData($("#search").val());
    });

});