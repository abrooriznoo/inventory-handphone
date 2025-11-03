$(document).ready(function () {
  $('#formAuthentication').on('submit', function (e) {
    e.preventDefault() // Mencegah reload halaman

    // Jika semua validasi lolos, kirim data ke server
    const formData = $(this).serialize()

    console.log('Base URL:', base_url) // <- Tambahkan ini

    $.ajax({
      url: base_url + '/crud/users.php',
      method: 'POST',
      dataType: 'json',
      data: formData + '&action=login',
      success: function (response) {
        console.log('Response:', response) // <- Tambahkan ini
        if (response.status === 1) {
          // alert('Login berhasil!')
          $('#formAuthentication')[0].reset()
          window.location.href = base_url + '/'
        } else {
          alert('Login gagal: ' + response.message)
        }
      },
      error: function (xhr, status, error) {
        console.error(error)
        console.log(xhr.responseText)
        // console.log(formData)
        alert('Terjadi kesalahan saat mengirim data.')
      },
    })
  })
})
