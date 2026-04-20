$(window).on('load', function () {
    $('#sort-button').on('click', function () {
        let dropdown = $('#sort-button-dropdown');
        if (dropdown.css('display') === 'none') {
            dropdown.css('display', 'block');
        } else {
            dropdown.hide();
        }
    });

    $(window).on('click', function (event) {
        let targetId = event.target.id;
        if (targetId !== 'sort-button' && $(event.target).parents('#sort-button-dropdown').length === 0) {
            $('#sort-button-dropdown').hide();
        }
    });

    $('.sort-type-radio-wrap').on('click', function (event) {
        let $input = $(this).find('input:first');
        $input.prop('checked', true);
    });

    $('.dropdown-sort-button').on('click', function (event) {
        let sortDirection = document.querySelector('input[name="sort"]:checked').value;
        let sortType = null;
        switch (this.id) {
            case "sort-by-views":
                sortType = 1;
                break;
            case "sort-by-date":
                sortType = 2;
                break;
            default:
                return;
        }

        updateUrl({
            'sortDirection': sortDirection,
            'sortType': sortType,
        });
        location.reload();
    });

    $('.page-link').on('click', function (event) {
        updateUrl({
            'page': this.value,
        });
        location.reload();
    });
});

function updateUrl(params) {
    // 1. Берем текущий URL
    let url = new URL(window.location.href);

    // 2. Меняем параметр (например, ID категории)
    for (let key in params) {
        url.searchParams.set(key, params[key]);
    }

    // 3. Обновляем URL в строке браузера без перезагрузки
    window.history.pushState({}, '', url);
}