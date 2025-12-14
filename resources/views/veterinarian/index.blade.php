<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Shelter Dashboard - Furshield</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;600;700&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
<style>
:root {
    --light-bg: #f3f0f8;
    --white-card: rgba(255,255,255,0.95);
    --main-text: #0A192F;
    --heading-color: #000000; /* black headings */
    --light-border: #e0e0e0;
    --radius: 15px;
    --transition: all 0.3s ease-in-out;
    --light-hover: rgba(0,0,0,0.05);
}

body {
    background-color: var(--light-bg);
    color: var(--main-text);
    font-family: 'Poppins', sans-serif;
    margin: 0;
    padding: 40px 30px;
}

.card {
    border-radius: var(--radius);
    background: var(--white-card);
    box-shadow: 0 10px 25px rgba(0,0,0,0.08);
    transition: var(--transition);
    padding: 20px;
    margin-bottom: 30px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}
.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 35px rgba(0,0,0,0.15);
}
.card h3, .tasks h4, .notifications h4, .featured-products h4, .appointments h4, .quick-actions h4 {
    margin-bottom: 10px;
    color: var(--heading-color);
    font-family: 'Montserrat', sans-serif;
    font-weight: 700;
}
.card .number {
    font-size: 2.2rem;
    font-weight: 700;
    color: var(--main-text);
}
.card small {
    color: #6c757d;
}

.table thead {
    background-color: var(--heading-color);
    color: #fff;
}
.table td, .table th {
    vertical-align: middle;
}
.table tbody tr:hover {
    background-color: var(--light-hover);
}

.tasks, .notifications, .featured-products, .appointments, .quick-actions {
    background: var(--white-card);
    border-radius: var(--radius);
    box-shadow: 0 10px 25px rgba(0,0,0,0.08);
    padding: 20px;
    margin-bottom: 30px;
}

.tasks .list-group-item, .notifications .list-group-item {
    background: transparent !important;
    border-bottom: 1px solid var(--light-border);
    color: var(--main-text);
}

.badge-custom {
    background-color: var(--heading-color);
    color: #fff;
    font-weight: 500;
    border-radius: 10px;
    padding: 5px 10px;
}

.row-equal > [class*='col-'] {
    display: flex;
    flex-direction: column;
}

@media (max-width:768px){
    body { padding: 20px 15px; }
}
</style>
</head>
@include('veterinarian.navbar')

<body>
<main style="margin-left: 220px; padding: 30px;">
<div class="container-fluid mt-5">

    <!-- Top Cards -->
    <div class="row g-4 mb-4 row-equal">
        <div class="col-md-3 col-sm-6 d-flex">
            <div class="card text-center w-100">
                <h3><i class="fas fa-paw"></i> Pets Adopted</h3>
                <div class="number" data-target="78">0</div>
                <small>This Month</small>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 d-flex">
            <div class="card text-center w-100">
                <h3><i class="fas fa-home"></i> Shelters</h3>
                <div class="number" data-target="15">0</div>
                <small>Registered Shelters</small>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 d-flex">
            <div class="card text-center w-100">
                <h3><i class="fas fa-hand-holding-heart"></i> Donations</h3>
                <div class="number" data-target="13500">PKR 0</div>
                <small>Total Donations</small>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 d-flex">
            <div class="card text-center w-100">
                <h3><i class="fas fa-calendar-check"></i> Appointments</h3>
                <div class="number" data-target="45">0</div>
                <small>Veterinary</small>
            </div>
        </div>
    </div>

    <!-- Featured Products -->
    <div class="featured-products">
        <h4><i class="fas fa-star"></i> Featured Products</h4>
        <div class="row g-3">
            <div class="col-md-4">
                <div class="card p-3 text-center">
                    <span class="badge badge-custom mb-2">Featured</span>
                    <h5>Dog Food - Premium</h5>
                    <p>Nutritious food for your furry friend.</p>
                    <strong>PKR 1,200</strong>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-3 text-center">
                    <span class="badge badge-custom mb-2">Featured</span>
                    <h5>Cat Toy - Interactive</h5>
                    <p>Keep your cat active and playful.</p>
                    <strong>PKR 800</strong>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-3 text-center">
                    <span class="badge badge-custom mb-2">Featured</span>
                    <h5>Pet Shampoo - Herbal</h5>
                    <p>Gentle care for soft and shiny coat.</p>
                    <strong>PKR 950</strong>
                </div>
            </div>
        </div>
    </div>

    <!-- Latest Adoptions Table -->
    <div class="card p-3 mt-4">
        <h4 class="mb-3"><i class="fas fa-dog"></i> Latest Pet Adoptions</h4>
        <div class="table-responsive">
            <table class="table table-hover text-center align-middle">
                <thead>
                    <tr>
                        <th>Pet ID</th>
                        <th>Name</th>
                        <th>Adopter</th>
                        <th>Date</th>
                        <th>Shelter</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>#P501</td>
                        <td>Shadow</td>
                        <td>Ayesha K.</td>
                        <td>2025-09-15</td>
                        <td>Happy Paws</td>
                    </tr>
                    <tr>
                        <td>#P502</td>
                        <td>Luna</td>
                        <td>Ali R.</td>
                        <td>2025-09-14</td>
                        <td>City Rescue</td>
                    </tr>
                    <tr>
                        <td>#P503</td>
                        <td>Charlie</td>
                        <td>Sana T.</td>
                        <td>2025-09-13</td>
                        <td>Paws & Claws</td>
                    </tr>
                    <tr>
                        <td>#P504</td>
                        <td>Bella</td>
                        <td>Bilal A.</td>
                        <td>2025-09-12</td>
                        <td>Furshield Shelter</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pending Tasks -->
    <div class="tasks">
        <h4><i class="fas fa-tasks"></i> Pending Tasks</h4>
        <ul class="list-group list-group-flush">
            <li class="list-group-item">Review Adoption Applications <span class="badge badge-custom float-end">High</span></li>
            <li class="list-group-item">Verify Shelter Registrations <span class="badge badge-custom float-end">Pending</span></li>
            <li class="list-group-item">Process Donations <span class="badge badge-custom float-end">Completed</span></li>
        </ul>
    </div>

    <!-- Announcements -->
    <div class="notifications">
        <h4><i class="fas fa-bell"></i> Announcements</h4>
        <ul class="list-group list-group-flush">
            <li class="list-group-item">New shelter "Animal Haven" registered.</li>
            <li class="list-group-item">Upcoming Adoption Event: Oct 5th</li>
            <li class="list-group-item">Volunteer Registration Drive starts next week.</li>
        </ul>
    </div>

</div>
</main>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.0/jquery.min.js"></script>
<script>
const counters = document.querySelectorAll('.number');
counters.forEach(counter => {
    const updateCount = () => {
        const target = +counter.getAttribute('data-target');
        let count = +counter.innerText.replace(/\D/g,'');
        let speed = target / 100;
        if(count < target) {
            counter.innerText = counter.id === 'revenue' ? `PKR ${Math.ceil(count + speed)}` : Math.ceil(count + speed);
            setTimeout(updateCount, 30);
        } else {
            counter.innerText = counter.id === 'revenue' ? `PKR ${target}` : target;
        }
    }
    updateCount();
});
</script>
</body>
</html>
