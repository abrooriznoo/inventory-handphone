$(document).ready(function () {
  const categoryModal = new bootstrap.Modal(
    document.getElementById('categoryModal')
  )
  const form = $('#categoryForm')

  // Open form in "Create" mode
  $('.btn-add-user').on('click', function () {
    $('#categoryModalLabel').text('Add Category')
    form[0].reset()
    $('#categoryId').val('')
    form.data('action', 'create_category')
    categoryModal.show()
  })

  // Open form in "Edit" mode
  $('.btn-edit-category').on('click', function () {
    $('#categoryModalLabel').text('Edit Category')
    $('#categoryName').val($(this).data('category_name'))
    $('#categoryId').val($(this).data('category_id'))
    form.data('action', 'update_category')

    $('#btn-submit').text('Update')
    categoryModal.show()
  })

  // Submit form (Create/Edit)
  form.on('submit', function (e) {
    e.preventDefault()

    const categoryName = $('#categoryName').val().trim()

    // Validate category name
    if (categoryName === '') {
      alert('Category name cannot be empty.')
      return
    }

    const formData = form.serialize() + '&action=' + form.data('action')

    $.ajax({
      url: base_url + '/crud/categories.php',
      method: 'POST',
      data: formData,
      dataType: 'json',
      success: function (response) {
        if (response.status === 1) {
          alert(response.messages || 'Success!')
          categoryModal.hide()
          location.reload()
        } else {
          alert('Failed: ' + (response.messages || 'Unknown error'))
        }
      },
      error: function () {
        alert('An error occurred while submitting the form.')
      },
    })
  })

  // Handle delete category - open modal
  $('.btn-delete-category').on('click', function () {
    const categoryId = $(this).data('category-id')
    $('#deleteCategoryId').val(categoryId) // Set the category ID to the hidden input field in the modal
    $('#deleteCategoryModal').modal('show') // Show the delete confirmation modal
  })

  // Handle form submission to delete category
  $('#deleteCategoryForm').on('submit', function (e) {
    e.preventDefault()
    const categoryId = $('#deleteCategoryId').val()

    $.ajax({
      url: base_url + '/crud/categories.php',
      method: 'POST',
      data: {
        action: 'delete_category',
        category_id: categoryId,
      },
      dataType: 'json',
      success: function (response) {
        if (response.status === 1) {
          alert('Category deleted successfully!')
          $('#deleteCategoryModal').modal('hide') // Close the modal
          location.reload() // Reload the page to update the table
        } else {
          alert('Failed to delete category: ' + response.messages)
        }
      },
      error: function () {
        alert('Error occurred while deleting the category.')
      },
    })
  })
})
