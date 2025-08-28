# Demo Data Implementation Plan for Restaurant Dashboard

This document outlines the detailed implementation plan for adding demo data to the restaurant dashboard. The plan includes modifications to the existing JavaScript code to integrate the demo data structures created earlier.

## 1. Data Loading Functionality

To implement data loading functionality for the demo data, we need to modify the existing JavaScript code in `script.js` to:

1. Create demo data objects that mirror the JSON structures
2. Modify the data access functions to use demo data when no real data is available
3. Ensure that all dashboard functions work with the demo data

### Implementation Steps:

1. Add demo data objects at the top of the script.js file:
```javascript
// Demo data for restaurant menu items
const demoMenuItems = [
  {
    id: 1,
    name: "Margherita Pizza",
    price: 12.99,
    description: "Classic pizza with tomato sauce, mozzarella, and basil",
    image: "https://images.unsplash.com/photo-1565299624946-b28f40a0ae38",
    restaurant: "Pizza Palace"
  },
  {
    id: 2,
    name: "Pepperoni Pizza",
    price: 14.99,
    description: "Traditional pizza with spicy pepperoni",
    image: "https://images.unsplash.com/photo-1628840042765-356cda07504e",
    restaurant: "Pizza Palace"
  },
  {
    id: 3,
    name: "Vegetarian Pizza",
    price: 13.99,
    description: "Loaded with fresh vegetables",
    image: "https://images.unsplash.com/photo-1541592106381-b31e9677c0e5",
    restaurant: "Pizza Palace"
  }
];

// Demo data for restaurant orders
const demoOrders = [
  {
    id: 1001,
    userId: "user1",
    restaurantId: "pizzapalace",
    items: [
      {
        id: 1,
        name: "Margherita Pizza",
        price: 12.99,
        quantity: 1,
        restaurant: "Pizza Palace"
      },
      {
        id: 3,
        name: "Garlic Bread",
        price: 4.99,
        quantity: 1,
        restaurant: "Pizza Palace"
      }
    ],
    total: 17.98,
    status: "delivered",
    date: "2023-01-15",
    deliveryPerson: "Raisha Delivery",
    timestamp: 1673764800000
  },
  {
    id: 1002,
    userId: "user2",
    restaurantId: "pizzapalace",
    items: [
      {
        id: 2,
        name: "Pepperoni Pizza",
        price: 14.99,
        quantity: 2,
        restaurant: "Pizza Palace"
      },
      {
        id: 4,
        name: "Caesar Salad",
        price: 6.99,
        quantity: 1,
        restaurant: "Pizza Palace"
      }
    ],
    total: 36.97,
    status: "preparing",
    date: "2023-01-16",
    deliveryPerson: "",
    timestamp: 1673851200000
  }
];
```

## 2. Modify the "Manage Menu" View

The `showManageMenu()` function needs to be modified to display demo menu items when no real menu items are available.

### Current Implementation:
```javascript
function showManageMenu() {
  const dashboardMain = document.querySelector('#restaurantDashboardContainer .dashboard-main .container');
  const restaurant = users.restaurant.find(r => r.username === currentUser.username);
  
  // Update active link
  document.querySelectorAll('.dashboard-link').forEach(link => link.classList.remove('active'));
  document.getElementById('manageMenuBtn').classList.add('active');

  dashboardMain.innerHTML = `
      <h1 class="dashboard-title">Manage Menu</h1>
      <button id="addNewMenuItemBtn" class="btn btn-primary mb-4">Add New Menu Item</button>
      <div id="menuItemsGrid" class="menu-grid">
          ${renderMenuItemsForManagement(restaurant.menu)}
      </div>
  `;

  document.getElementById('addNewMenuItemBtn').addEventListener('click', showAddEditMenuItemForm);

  // Add event listeners for edit and delete buttons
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
          deleteMenuItem(itemId);
      });
  });
}
```

### Modified Implementation:
```javascript
function showManageMenu() {
  const dashboardMain = document.querySelector('#restaurantDashboardContainer .dashboard-main .container');
  const restaurant = users.restaurant.find(r => r.username === currentUser.username);
  
  // Use demo data if no restaurant menu items exist
  let menuItems = restaurant.menu;
  if (!menuItems || menuItems.length === 0) {
      menuItems = demoMenuItems;
  }
  
  // Update active link
  document.querySelectorAll('.dashboard-link').forEach(link => link.classList.remove('active'));
  document.getElementById('manageMenuBtn').classList.add('active');

  dashboardMain.innerHTML = `
      <h1 class="dashboard-title">Manage Menu</h1>
      <button id="addNewMenuItemBtn" class="btn btn-primary mb-4">Add New Menu Item</button>
      <div id="menuItemsGrid" class="menu-grid">
          ${renderMenuItemsForManagement(menuItems)}
      </div>
  `;

  document.getElementById('addNewMenuItemBtn').addEventListener('click', showAddEditMenuItemForm);

  // Add event listeners for edit and delete buttons
  document.querySelectorAll('.edit-menu-item').forEach(button => {
      button.addEventListener('click', function() {
          const itemId = parseInt(this.getAttribute('data-id'));
          const itemToEdit = menuItems.find(item => item.id === itemId);
          showAddEditMenuItemForm(itemToEdit);
      });
  });

  document.querySelectorAll('.delete-menu-item').forEach(button => {
      button.addEventListener('click', function() {
          const itemId = parseInt(this.getAttribute('data-id'));
          // In demo mode, we would show a message that this is demo data
          alert("This is demo data. In a real application, this item would be deleted.");
      });
  });
}
```

## 3. Modify the "View Orders" View

The `showViewOrders()` function needs to be modified to display demo orders when no real orders exist.

### Current Implementation:
```javascript
function showViewOrders() {
  const dashboardMain = document.querySelector('#restaurantDashboardContainer .dashboard-main .container');
  const restaurant = users.restaurant.find(r => r.username === currentUser.username);
  
  // Update active link
  document.querySelectorAll('.dashboard-link').forEach(link => link.classList.remove('active'));
  document.getElementById('viewOrdersBtn').classList.add('active');

  const restaurantOrders = orders.filter(order => order.restaurantId === restaurant.username);

  dashboardMain.innerHTML = `
      <h1 class="dashboard-title">Your Orders</h1>
      <div id="orderList" class="order-list">
          ${renderRestaurantOrders(restaurantOrders)}
      </div>
  `;

  // Add event listeners for order actions
  document.querySelectorAll('.update-order-status').forEach(button => {
      button.addEventListener('click', function() {
          const orderId = parseInt(this.getAttribute('data-id'));
          const newStatus = this.getAttribute('data-status');
          updateOrderStatus(orderId, newStatus);
      });
  });
}
```

### Modified Implementation:
```javascript
function showViewOrders() {
  const dashboardMain = document.querySelector('#restaurantDashboardContainer .dashboard-main .container');
  const restaurant = users.restaurant.find(r => r.username === currentUser.username);
  
  // Use demo data if no restaurant orders exist
  let restaurantOrders = orders.filter(order => order.restaurantId === restaurant.username);
  if (restaurantOrders.length === 0) {
      restaurantOrders = demoOrders;
  }
  
  // Update active link
  document.querySelectorAll('.dashboard-link').forEach(link => link.classList.remove('active'));
  document.getElementById('viewOrdersBtn').classList.add('active');

  dashboardMain.innerHTML = `
      <h1 class="dashboard-title">Your Orders</h1>
      <div id="orderList" class="order-list">
          ${renderRestaurantOrders(restaurantOrders)}
      </div>
  `;

  // Add event listeners for order actions
  document.querySelectorAll('.update-order-status').forEach(button => {
      button.addEventListener('click', function() {
          const orderId = parseInt(this.getAttribute('data-id'));
          const newStatus = this.getAttribute('data-status');
          // In demo mode, show a message instead of actually updating
          alert(`In a real application, this would update order #${orderId} to status: ${newStatus.replace('-', ' ')}`);
      });
  });
}
```

## 4. Add Functionality to Load Demo Data When Dashboard is Initialized

We need to modify the `showRestaurantDashboard()` function to initialize demo data when the dashboard loads.

### Current Implementation:
```javascript
function showRestaurantDashboard() {
  // Hide all other containers
  document.getElementById('mainContainer').style.display = 'none';
  document.getElementById('dashboardContainer').style.display = 'none';
  document.getElementById('restaurantDashboardContainer').style.display = 'block';

  // Set up event listeners for the restaurant dashboard
  document.getElementById('manageMenuBtn').addEventListener('click', showManageMenu);
  document.getElementById('viewOrdersBtn').addEventListener('click', showViewOrders);
  document.getElementById('logoutBtn').addEventListener('click', logout);

  // Default view is Manage Menu
  showManageMenu();
}
```

### Modified Implementation:
```javascript
function showRestaurantDashboard() {
  // Hide all other containers
  document.getElementById('mainContainer').style.display = 'none';
  document.getElementById('dashboardContainer').style.display = 'none';
  document.getElementById('restaurantDashboardContainer').style.display = 'block';

  // Set up event listeners for the restaurant dashboard
  document.getElementById('manageMenuBtn').addEventListener('click', showManageMenu);
  document.getElementById('viewOrdersBtn').addEventListener('click', showViewOrders);
  document.getElementById('logoutBtn').addEventListener('click', logout);

  // Show a welcome message with demo data information
  const dashboardMain = document.querySelector('#restaurantDashboardContainer .dashboard-main .container');
  dashboardMain.innerHTML = `
    <h1 class="dashboard-title">Restaurant Dashboard</h1>
    <div class="welcome-message">
      <p>Welcome to the Restaurant Dashboard. This demo shows how your dashboard would look with real data.</p>
      <p>Click on "Manage Menu" or "View Orders" to see demo data in action.</p>
    </div>
  `;

  // Default view is Manage Menu
  // showManageMenu(); // We'll let the user choose what to view
}
```

## 5. Testing the Dashboard with Demo Data

To test the dashboard with demo data:

1. Load the index.html page in a browser
2. Log in as a restaurant user (e.g., "pizzapalace" with password "resto123")
3. Click on the restaurant dashboard link
4. Observe that demo data is displayed in both "Manage Menu" and "View Orders" views
5. Verify that all interactive elements work as expected with the demo data

## 6. Future Enhancements

Potential future enhancements to consider:

1. Add more diverse demo data for different types of restaurants
2. Implement a toggle to switch between demo data and real data
3. Add visual indicators to clearly show when demo data is being displayed
4. Create a tutorial mode that guides users through the dashboard features using demo data