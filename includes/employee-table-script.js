function filterTable() {
    const department = document.getElementById("department").value;
    const group = document.getElementById("group").value;
    const practice = document.getElementById("practice").value;
    const gender = document.getElementById("gender").value;
    const location = document.getElementById("location").value;
    const typeOfHr = document.getElementById("type-of-hr").value;
    const workStatus = document.getElementById("work-status").value;

    const query = `department=${department}&group=${group}&practice=${practice}&gender=${gender}&location=${location}&typeOfHr=${typeOfHr}&workStatus=${workStatus}`;

    window.location.href = "index.php?" + query;
}

