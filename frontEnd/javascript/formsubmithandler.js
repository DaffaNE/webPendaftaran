document.addEventListener("DOMContentLoaded", function () {
  const form = document.querySelector("form");
  if (!form) return;

  form.addEventListener("submit", async function (e) {
    e.preventDefault();
    
    // Show loading state
    const submitBtn = form.querySelector('button[type="submit"]');
    if (submitBtn) {
      submitBtn.disabled = true;
      submitBtn.textContent = 'Mengirim...';
    }
    
    try {
      // Get form data
      const formData = new FormData(form);
      const data = Object.fromEntries(formData.entries());
      
      // Submit to PHP API
      const response = await fetch('../../api/pendaftar.php?action=create', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
        },
        body: JSON.stringify(data)
      });
      
      const result = await response.json();
      
      if (result.success) {
        // Show success popup if function exists
        if (typeof showThankYouPopup === 'function') {
          showThankYouPopup();
        } else {
          alert('Pendaftaran berhasil! UUID Anda: ' + result.data.uuid);
        }
        
        // Reset form
        form.reset();
      } else {
        alert('Pendaftaran gagal: ' + (result.message || 'Terjadi kesalahan'));
      }
      
    } catch (error) {
      console.error('Error:', error);
      alert('Terjadi kesalahan saat mengirim data. Silakan coba lagi.');
    }
    
    // Reset button state
    if (submitBtn) {
      submitBtn.disabled = false;
      submitBtn.textContent = 'Daftar Sekarang';
    }
  });
});
