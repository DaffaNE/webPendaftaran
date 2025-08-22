<?php
// Popup loader for various popups
?>

<!-- Placeholder popup notifikasi -->
<div id="popup-placeholder"></div>

<!-- Load popup cek status -->
<div id="popup-cek-status-placeholder"></div>

<script>
  // Load popup cek status
  fetch("komponen/popup/popupcekstatus.html")
    .then(res => {
      if (!res.ok) {
        throw new Error(`HTTP error! status: ${res.status}`);
      }
      return res.text();
    })
    .then(html => {
      document.getElementById("popup-cek-status-placeholder").innerHTML = html;
    })
    .catch(error => {
      console.log("Popup cek status not found, skipping...", error);
    });

  // Load thank you popup if needed
  fetch("komponen/popup/popupthankyou.html")
    .then(res => {
      if (!res.ok) {
        throw new Error(`HTTP error! status: ${res.status}`);
      }
      return res.text();
    })
    .then(html => {
      // Store for later use when needed
      window.thankYouPopupHTML = html;
    })
    .catch(error => {
      console.log("Thank you popup not found, skipping...", error);
    });
</script>
</script>
