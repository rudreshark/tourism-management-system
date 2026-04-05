# Tourism Management System

## Overview
The Tourism Management System is a web-based application designed to manage tourism packages and facilitate the booking process for users. The system allows users to view available tourism packages, select transport options, and enter personal details for booking without requiring user login or registration.

## Project Structure
```
tourism-management-system
├── index.php            # Homepage displaying tourism packages
├── booking_step1.php    # First step of the booking process
├── booking_step2.php    # Second step of the booking process
├── admin.php            # Admin page for viewing booking records
├── styles.css           # CSS styles for the application
├── database.sql         # SQL script for database setup
└── README.md            # Project documentation
```

## Features
- **Homepage**: Displays all tourism packages in a modern card layout with details such as package name, location, description, distance, base price, and a "Book Now" button.
- **Booking Process**: 
  - Step 1: Users can select the number of people and transport type.
  - Step 2: Users enter personal details and confirm their booking.
- **Transport Validation**: Ensures that the selected transport type is valid based on the number of people and distance.
- **Cost Calculation**: Automatically calculates the total cost based on the selected package and number of people.
- **Admin Panel**: Allows administrators to view all booking records in a structured format.

## Setup Instructions
1. **Database Setup**:
   - Run the SQL script in `database.sql` to create the necessary tables and insert sample data into your SQL Server database.
   
2. **File Configuration**:
   - Ensure that the PHP files are configured to connect to your SQL Server database using the appropriate credentials.

3. **Accessing the Application**:
   - Open `index.php` in your web browser to view the homepage and start the booking process.

## Usage Guidelines
- Users can browse through the available tourism packages and click on "Book Now" to initiate the booking process.
- Follow the prompts to enter the required information and complete the booking.
- Admins can log in to `admin.php` to view all booking records.

## Technologies Used
- PHP
- HTML
- CSS
- SQL Server

## Conclusion
This Tourism Management System provides a user-friendly interface for managing tourism packages and bookings, making it easier for users to plan their trips.