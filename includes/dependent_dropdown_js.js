function setupDeptGroupPractice(deptId, groupId, practiceId) {
  const deptSelect = document.getElementById(deptId);
  const groupSelect = document.getElementById(groupId);
  const practiceSelect = document.getElementById(practiceId);

  if (!deptSelect || !groupSelect || !practiceSelect) return;

  deptSelect.addEventListener('change', function () {
    const deptIdValue = this.value;
    groupSelect.innerHTML = '<option selected>Select Group</option>';
    practiceSelect.innerHTML = '<option selected>Select Practice</option>';

    fetch(window.path + 'includes/get_groups.php?department_id=' + deptIdValue)
      .then(res => res.json())
      .then(data => {
        groupSelect.innerHTML = '<option selected>Select Group</option>';
        data.forEach(group => {
          groupSelect.innerHTML += `<option value="${group.group_id}">${group.group_name}</option>`;
        });
      });
  });

  groupSelect.addEventListener('change', function () {
    const groupIdValue = this.value;
    fetch(window.path + 'includes/get_practices.php?group_id=' + groupIdValue)
      .then(res => res.json())
      .then(data => {
        practiceSelect.innerHTML = '<option selected>Select Practice</option>';
        data.forEach(practice => {
          practiceSelect.innerHTML += `<option value="${practice.practice_id}">${practice.practice_name}</option>`;
        });
      });
  });
}

setupDeptGroupPractice('emp-det-department', 'emp-det-group', 'emp-det-practice');
setupDeptGroupPractice('department', 'group', 'practice');
setupDeptGroupPractice('employment_history_department', 'employment_history_group', 'employment_history_practice');
setupDeptGroupPractice('role-department', 'role-group', 'role-practice');
setupDeptGroupPractice('badge-department', 'badge-group', 'badge-practice');
setupDeptGroupPractice('cert-department', 'cert-group', 'cert-practice');
setupDeptGroupPractice('update-department', 'update-group', 'update-practice');

