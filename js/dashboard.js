// js/dashboard.js

// Make sure the DOM is fully loaded before running scripts
document.addEventListener('DOMContentLoaded', function() {
    // This function will be called when the DOM is ready.
    // We will add event listeners and other setup here.
});

// Function to attach event listeners to menu item action buttons
function attachMenuItemActionListeners() {
    const restaurant = users.restaurant.find(r => r.username === currentUser.username);

    document.querySelectorAll('.edit-menu-item').forEach(button => {
        button.addEventListener('click', function() {
            const itemId = parseInt(this.getAttribute('data-id'));
            const itemToEdit = restaurant.menu.find(item => item.id === itemId);
            showAddEditMenuItemForm(itemToEdit);
        });
    });

    document.querySelectorAll('.delete-menu-item').forEach(button => {
        button.addEventListener('click', function() {
            const itemId = parseInt(this.getAttribute('data-id'));
            if (confirm('Are you sure you want to delete this item?')) {
                deleteMenuItem(itemId);
            }
        });
    });
}

// Function to show the form for adding or editing a menu item
function showAddEditMenuItemForm(item = null) {
    const dashboardMain = document.querySelector('.dashboard-main .container'); // Use main dashboard container
    const isEdit = item !== null;
    const formTitle = isEdit ? 'Edit Menu Item' : 'Add New Menu Item';
    const submitText = isEdit ? 'Update Item' : 'Add Item';

    dashboardMain.innerHTML = `
        <div class="dashboard-form">
            <h1 class="dashboard-title">${formTitle}</h1>
            <form id="menuItemForm">
                <input type="hidden" id="itemId" value="${isEdit ? item.id : ''}">
                <div class="form-group">
                    <label for="itemName">Item Name:</label>
                    <input type="text" id="itemName" value="${isEdit ? item.name : ''}" required>
                </div>
                <div class="form-group">
                    <label for="itemPrice">Price (in USD):</label>
                    <input type="number" id="itemPrice" step="0.01" value="${isEdit ? item.price : ''}" required>
                </div>
                <div class="form-group">
                    <label for="itemDescription">Description:</label>
                    <textarea id="itemDescription" rows="4" required>${isEdit ? item.description : ''}</textarea>
                </div>
                <div class="form-group">
                    <label for="itemImage">Image URL:</label>
                    <input type="text" id="itemImage" value="${isEdit ? item.image : ''}" placeholder="https://example.com/image.jpg">
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">${submitText}</button>
                    <button type="button" class="btn btn-outline" id="cancelMenuForm">Cancel</button>
                </div>
            </form>
        </div>
    `;

    document.getElementById('cancelMenuForm').addEventListener('click', showDashboard); // Go back to main dashboard

    document.getElementById('menuItemForm').addEventListener('submit', function(event) {
        event.preventDefault();
        saveMenuItem(isEdit);
    });
}

// Function to save (add or update) a menu item
function saveMenuItem(isEdit) {
    const restaurant = users.restaurant.find(r => r.username === currentUser.username);
    const name = document.getElementById('itemName').value.trim();
    const price = parseFloat(document.getElementById('itemPrice').value);
    const description = document.getElementById('itemDescription').value.trim();
    const image = document.getElementById('itemImage').value.trim();

    if (!name || isNaN(price) || !description) {
        showToast('Please fill all required fields.', 'error');
        return;
    }

    if (isEdit) {
        const itemId = parseInt(document.getElementById('itemId').value);
        const itemIndex = restaurant.menu.findIndex(item => item.id === itemId);
        if (itemIndex > -1) {
            restaurant.menu[itemIndex] = { ...restaurant.menu[itemIndex], name, price, description, image };
            showToast('Menu item updated successfully!', 'success');
        }
    } else {
        const newId = restaurant.menu.length > 0 ? Math.max(...restaurant.menu.map(i => i.id)) + 1 : 1;
        restaurant.menu.push({ id: newId, name, price, description, image, restaurant: restaurant.restaurant });
        showToast('New menu item added successfully!', 'success');
    }

    showDashboard(); // Go back to main dashboard
}

// Function to delete a menu item
function deleteMenuItem(itemId) {
    const restaurant = users.restaurant.find(r => r.username === currentUser.username);
    restaurant.menu = restaurant.menu.filter(item => item.id !== itemId);
    showToast('Menu item deleted successfully!', 'success');
    showDashboard(); // Go back to main dashboard
}

// Function to update the status of an order (can be used by admin and restaurant)
function updateOrderStatus(orderId, newStatus) {
    const order = orders.find(o => o.id === orderId);
    if (!order) {
        showToast('Order not found!', 'error');
        return;
    }

    order.status = newStatus;
    order.timestamp = Date.now(); // Update timestamp to reflect the change time

    // In a real application, you would also handle assigning a delivery partner
    if (newStatus === ORDER_STATUS.READY) {
        // Placeholder for delivery assignment logic
        console.log(`Order #${orderId} is ready for pickup.`);
    }

    showToast(`Order #${orderId} status updated to ${newStatus.replace(/-/g, ' ')}.`, 'success');
    showDashboard(); // Refresh the main dashboard view
}