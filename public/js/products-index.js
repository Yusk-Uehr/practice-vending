const delete_forms = document.querySelectorAll('.product-list__delete-form');

delete_forms.forEach(function (form) {
    form.addEventListener('submit', function (event) {
        if (!confirm('この商品を削除してもよろしいですか？')) {
            event.preventDefault();
        }
    });
});
