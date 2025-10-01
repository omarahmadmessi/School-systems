function showUpload(id) {
  document.getElementById('student_id_field').value = id;
  document.getElementById('uploadBox').style.display = 'flex';
}

function hideUpload() {
  document.getElementById('uploadBox').style.display = 'none';
}
