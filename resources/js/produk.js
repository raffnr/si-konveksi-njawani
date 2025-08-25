document.addEventListener("DOMContentLoaded", () => {
  const userProfile = document.querySelector(".user-profile");

  if (userProfile) {
    userProfile.addEventListener("click", () => {
      // Di sini Anda bisa menambahkan logika untuk menampilkan/menyembunyikan menu dropdown
      console.log("User profile clicked! Implement dropdown logic here.");
      // Contoh: userProfile.classList.toggle('active');
    });
  }
});
