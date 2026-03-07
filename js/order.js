let baseUrl = document.querySelector('.panel').dataset.baseUrl;
let currentOrderId = 0;
let orderItems = [];

// Найти заказ
document.getElementById('findOrderBtn').onclick = function() {
    let tableNumber = document.getElementById('tableNumber').value;
    
    fetch(baseUrl + 'officiant/get_order', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: 'table=' + tableNumber
    })
    .then(response => response.json())
    .then(data => {
        if (data.error) {
            document.getElementById('errorMessage').style.display = 'block';
            document.getElementById('errorMessage').innerText = data.error;
            document.getElementById('orderInfo').style.display = 'none';
        } else {
            currentOrderId = data.id;
            document.getElementById('tableDisplay').innerText = data.table;
            document.getElementById('orderDisplay').innerText = data.id;
            document.getElementById('errorMessage').style.display = 'none';
            document.getElementById('orderInfo').style.display = 'block';
            
            orderItems = [];
            for (let i = 0; i < data.items.length; i++) {
                orderItems.push({
                    id: parseInt(data.items[i].id_dish),
                    name: data.items[i].dish_name,
                    quantity: parseInt(data.items[i].quantity)
                });
            }
            displayOrderItems();
        }
    });
};

// Отображение блюд в таблице
function displayOrderItems() {
    let html = '';
    let total = 0;
    
    for (let i = 0; i < orderItems.length; i++) {
        // Получаем цену из datalist по ID
        let price = 0;
        let options = document.querySelectorAll('#dishList option');
        for (let j = 0; j < options.length; j++) {
            if (parseInt(options[j].dataset.id) === orderItems[i].id) {
                price = parseInt(options[j].dataset.price);
                break;
            }
        }
        
        total += orderItems[i].quantity * price;
        
        html += '<tr>' +
            '<td>' + orderItems[i].name + '</td>' +
            '<td>' + orderItems[i].quantity + '</td>' +
            '<td><button class="btn btn-danger btn-sm" onclick="removeItem(' + orderItems[i].id + ')">-</button></td>' +
            '</tr>';
    }
    
    document.getElementById('orderItemsList').innerHTML = html;
    document.getElementById('totalAmount').innerText = 'Общая сумма: ' + total + ' руб.';
}

// Добавить блюдо
document.getElementById('addDishBtn').onclick = function() {
    if (currentOrderId === 0) {
        alert('Сначала найдите заказ');
        return;
    }
    
    let dishSearch = document.getElementById('dishSearch');
    let dishName = dishSearch.value;
    let dishId = null;
    
    // Ищем ID по названию в datalist
    let options = document.querySelectorAll('#dishList option');
    for (let i = 0; i < options.length; i++) {
        if (options[i].value === dishName) {
            dishId = parseInt(options[i].dataset.id);
            break;
        }
    }
    
    if (dishId === null) {
        alert('Выберите блюдо из списка');
        return;
    }
    
    let quantity = parseInt(document.getElementById('dishQuantity').value);
    
    // Защита от некорректного ввода
    if (isNaN(quantity) || quantity < 1) {
        quantity = 1;
        document.getElementById('dishQuantity').value = 1;
    }
    
    // Ищем есть ли уже такое блюдо
    let found = false;
    for (let i = 0; i < orderItems.length; i++) {
        if (orderItems[i].id === dishId) {
            orderItems[i].quantity = orderItems[i].quantity + quantity;
            found = true;
            break;
        }
    }
    
    if (!found) {
        orderItems.push({
            id: dishId,
            name: dishName,
            quantity: quantity
        });
    }
    
    // Очищаем поле поиска
    dishSearch.value = '';
    
    displayOrderItems();
};

// Удалить блюдо (уменьшить количество)
function removeItem(dishId) {
    dishId = parseInt(dishId);
    
    for (let i = 0; i < orderItems.length; i++) {
        if (orderItems[i].id === dishId) {
            if (orderItems[i].quantity > 1) {
                orderItems[i].quantity = orderItems[i].quantity - 1;
            } else {
                orderItems.splice(i, 1);
            }
            break;
        }
    }
    displayOrderItems();
}

// Сохранить заказ
document.getElementById('saveBtn').onclick = function() {
    let itemsToSave = [];
    for (let i = 0; i < orderItems.length; i++) {
        itemsToSave.push({
            id: orderItems[i].id,
            quantity: orderItems[i].quantity
        });
    }
    
    fetch(baseUrl + 'officiant/save_order', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: 'order_id=' + currentOrderId + '&items=' + encodeURIComponent(JSON.stringify(itemsToSave))
    })
    .then(response => response.json())
    .then(data => {
        if (data.ok) {
            alert('Заказ сохранен');
        }
    });
};