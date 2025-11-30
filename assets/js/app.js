
function goToDate(role, dateVal){
    if(!dateVal) return;
    if(role==='employee'){
        window.location = 'employee/view_log.php?date='+dateVal;
    } else {
        window.location = 'admin/view_employee_logs.php?date='+dateVal;
    }
}
function confirmDelete(msg){
    return confirm(msg || 'Are you sure?');
}
