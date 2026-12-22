<!DOCTYPE html>
<html>

<head>
    <title>Mini Order Management System</title>

    <style>
        body {
            background-color: #eaf4f8;
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            color: #333;
        }

        /* Header */

        .header {
            background-color: #173f53;
            color: white;
            padding: 20px 6%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo h1 {
            margin: 0;
            font-size: 25px;
        }

        .logo p {
            margin: 7px 0 0;
            color: #c5dce5;
            font-size: 13px;
        }

        /* Navigation */

        .nav a {
            color: white;
            text-decoration: none;
            background-color: #397b91;
            padding: 10px 18px;
            border-radius: 5px;
            margin-left: 8px;
            display: inline-block;
            font-size: 14px;
        }

        .nav a:hover {
            background-color: #ffffff;
            color: #173f53;
        }

        /* Main Container */

        .container {
            width: 85%;
            max-width: 1150px;
            margin: 40px auto;
        }

        /* Hero Section */

        .hero {
            padding: 30px 10px;
            text-align: center;
        }

        .hero h4 {
            color: #397b91;
            letter-spacing: 2px;
            font-size: 13px;
        }

        .hero h1 {
            color: #173f53;
            font-size: 36px;
            margin: 15px 0;
        }

        .hero p {
            color: #61717a;
            font-size: 16px;
            line-height: 1.7;
        }

        /* Quote Section */

        .quote {
            background-color: #24566b;
            color: white;
            padding: 30px 20px;
            margin: 30px 0 45px;
            border-radius: 8px;
            text-align: center;
        }

        .quote h2 {
            font-size: 20px;
            font-style: italic;
            line-height: 1.8;
            font-weight: normal;
            margin: 0;
        }

        .quote p {
            color: #bcd8e2;
            font-size: 13px;
            margin-top: 15px;
        }

        /* About Section */

        .about-heading {
            text-align: center;
            margin-bottom: 30px;
        }

        .about-heading h1 {
            color: #173f53;
            font-size: 28px;
        }

        .about-heading p {
            color: #687982;
            line-height: 1.6;
        }

        /* Cards */

        .cards {
            display: flex;
            gap: 25px;
            margin-bottom: 40px;
        }

        .content {
            background-color: white;
            padding: 25px;
            flex: 1;
            border-radius: 8px;
            border: 1px solid #d6e3e8;
        }

        .content h2 {
            color: #24566b;
            border-bottom: 2px solid #dceaf0;
            padding-bottom: 12px;
            font-size: 21px;
        }

        .content p {
            color: #61717a;
            line-height: 1.7;
            font-size: 14px;
        }

        .content h3 {
            color: #24566b;
            font-size: 16px;
            margin-top: 20px;
        }

        .content ul {
            padding-left: 20px;
            line-height: 2;
            color: #45545c;
            font-size: 14px;
        }

        /* Footer */

        .footer {
            background-color: #173f53;
            color: white;
            text-align: center;
            padding: 18px;
            margin-top: 40px;
        }

        .footer p {
            margin: 0;
            font-size: 13px;
            color: #d0e2e9;
        }

        /* Responsive Design */

        @media (max-width: 800px) {

            .header {
                flex-direction: column;
                text-align: center;
                gap: 20px;
            }

            .nav a {
                margin: 5px;
            }

            .container {
                width: 90%;
            }

            .hero h1 {
                font-size: 28px;
            }

            .cards {
                flex-direction: column;
            }

            .quote h2 {
                font-size: 17px;
            }
        }
    </style>

</head>

<body>

    <!-- Header -->

    <div class="header">

        <div class="logo">

            <h1><i>Mini Order Management System</i></h1>

            <p>Smart Solutions for Products and Orders</p>

        </div>

        <div class="nav">

            <a href="http://localhost:8080/login">Login</a>

            <a href="http://localhost:8080/signUp">Sign Up</a>

            <a href="http://localhost:8080/aboutPage">About</a>

        </div>

    </div>


    <!-- Main Content -->

    <div class="container">

        <!-- Hero Section -->

        <div class="hero">

            <h4>SMART ORDER MANAGEMENT</h4>

            <h1>Manage Your Orders.<br>Simplify Your Business.</h1>

            <p>
                A centralized platform to manage products,
                clients and orders efficiently.
                Experience a simple and organized way
                to handle your business operations.
            </p>

        </div>


        <!-- Quote Section -->

        <div class="quote">

            <h2>
                "Chaos tamed in lines of code,<br>
                Every parcel finds its road;<br>
                From the cart to customer's hand,<br>
                Precision flows at your command."
            </h2>

            <p>MINI ORDER MANAGEMENT SYSTEM</p>

        </div>


        <!-- About Section -->

        <div id="about">

            <div class="about-heading">

                <h1><i>About The Project</i></h1>

                <p>
                    This platform provides dedicated dashboards
                    for administrators and clients to simplify
                    product and order management.
                </p>

            </div>


            <!-- Admin and Client Cards -->

            <div class="cards">

                <!-- Admin Card -->

                <div class="content">

                    <h2>01. Admin Dashboard</h2>

                    <p>
                        The Admin Dashboard provides centralized
                        control over the order management system.
                        Administrators can monitor and manage
                        overall business activities.
                    </p>

                    <h3>Key Responsibilities</h3>

                    <ul>

                        <li>View all available products.</li>

                        <li>View and manage client orders.</li>

                        <li>View client information.</li>

                        <li>Add new products.</li>

                        <li>Manage client accounts.</li>

                        <li>Update order quantities.</li>

                        <li>Manage products and orders.</li>

                    </ul>

                </div>


                <!-- Client Card -->

                <div class="content">

                    <h2>02. Client Dashboard</h2>

                    <p>
                        The Client Dashboard allows registered
                        clients to access and manage their own
                        products and order information through
                        a personal account.
                    </p>

                    <h3>Key Responsibilities</h3>

                    <ul>

                        <li>View personal products.</li>

                        <li>View personal orders.</li>

                        <li>Manage order information.</li>

                        <li>Delete their own orders.</li>

                        <li>Manage their own products.</li>

                        <li>View personal order details.</li>

                    </ul>

                </div>

            </div>

        </div>

    </div>


    <!-- Footer -->

    <div class="footer">

        <p>
            © 2026 Mini Order Management System |
            All Rights Reserved
        </p>

    </div>

</body>

</html>