$(document).ready(function () {
  const modal = new bootstrap.Modal(document.getElementById('modalUserForm'))
  const form = $('#form-user')

  // Open form in "Create" mode
  $('.btn-add-user').on('click', function () {
    $('#modalFormTitle').text('Create User')
    form[0].reset()
    $('#user_id').val('')
    form.data('action', 'create_users')
    modal.show()
  })

  // Open form in "Edit" mode
  $('.btn-edit-user').on('click', function () {
    $('#modalFormTitle').text('Edit User')
    form[0].reset()
    $('#user_id').val($(this).data('id'))
    $('#username').val($(this).data('username'))
    $('#email').val($(this).data('email'))
    $('#password').val('')
    $('#verify-password').val('')
    form.data('action', 'update_users')

    $('#password').attr('placeholder', 'Leave blank to keep current password')
    modal.show()
  })

  // Submit form (Create/Edit)
  form.on('submit', function (e) {
    e.preventDefault()

    const email = $('#email').val().trim()
    const password = $('#password').val()
    const verifyPassword = $('#verify-password').val()

    // Validasi email
    if (email === '') {
      alert('Email tidak boleh kosong.')
      $('#email').focus()
      return
    } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
      alert('Format email tidak valid.')
      $('#email').focus()
      return
    }

    // Validasi password (jika diisi)
    if (password !== '') {
      if (password !== verifyPassword) {
        alert('Password tidak sesuai.')
        $('#verify-password').focus()
        return
      } else if (password.length < 6) {
        alert('Password minimal 6 karakter.')
        $('#password').focus()
        return
      }
    }

    const formData = form.serialize() + '&action=' + form.data('action')

    $.ajax({
      url: base_url + '/crud/users.php',
      method: 'POST',
      data: formData,
      dataType: 'json',
      success: function (response) {
        if (response.status === 1) {
          alert(response.messages || 'Sukses!')
          modal.hide()
          location.reload()
        } else {
          alert('Gagal: ' + (response.messages || 'Unknown error'))
        }
      },
      error: function () {
        alert('Terjadi kesalahan saat mengirim data.')
      },
    })
  })

  // Handle delete user
  $('.btn-delete-user').on('click', function () {
    const userId = $(this).data('user-id')
    $('#delete_user_id').val(userId)
    $('#modalDeleteUser').modal('show')
  })

  // Confirm delete
  $('#btn-confirm-delete').on('click', function () {
    const userId = $('#delete_user_id').val()

    $.ajax({
      url: base_url + '/crud/users.php',
      method: 'POST',
      data: {
        action: 'delete_users', // Pastikan action sesuai dengan yang ada di PHP
        user_id: userId,
      },
      dataType: 'json',
      success: function (response) {
        if (response.status === 1) {
          alert('User deleted successfully!')
          $('#modalDeleteUser').modal('hide')
          location.reload() // Reload the page to update the table
        } else {
          alert('Failed to delete user: ' + response.messages)
        }
      },
      error: function () {
        alert('Error occurred while deleting the user.')
      },
    })
  })
})
