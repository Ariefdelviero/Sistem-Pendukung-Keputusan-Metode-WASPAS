const menuToggle = document.getElementById("menu-toggle");
const sidebar = document.getElementById("sidebar");
const content = document.getElementById("content");

menuToggle.addEventListener("click", () => {
  sidebar.classList.toggle("active"); // Pastikan ini menambah kelas 'active' untuk sidebar
  content.classList.toggle("shift"); // Pastikan ini menambah kelas 'shift' untuk konten utama
});

// Buka modal edit dan isi data
function openEditModal(id, nama, email) {
  document.getElementById("editModal").style.display = "block";
  document.getElementById("editId").value = id;
  document.getElementById("editNama").value = nama;
  document.getElementById("editEmail").value = email;
}

// Tutup modal
function closeEditModal() {
  document.getElementById("editModal").style.display = "none";
}

// Tutup modal jika klik di luar modal
window.onclick = function (event) {
  var modal = document.getElementById("editModal");
  if (event.target == modal) {
    modal.style.display = "none";
  }
};
