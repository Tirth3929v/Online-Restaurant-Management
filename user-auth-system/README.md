# User Authentication System

A full-stack user authentication system with admin approval and OTP verification. Users register, wait for admin approval, receive an OTP, and verify to log in. Admins can manage users and send OTPs.

## Features

- User registration with email and password
- Admin approval for new users
- OTP sending and verification
- Admin panel for user management
- In-memory data storage (for demo purposes)

## Technology Stack

- **Backend**: Node.js, Express.js
- **Frontend**: React, Tailwind CSS
- **Authentication**: JWT (simulated), OTP

## Project Structure

```
user-auth-system/
├── server.js          # Backend server
├── package.json       # Dependencies
├── App.jsx            # React frontend
├── index.html         # HTML entry point
└── README.md          # This file
```

## Setup Instructions

1. **Install Dependencies**:
   ```bash
   cd user-auth-system
   npm install
   ```

2. **Start the Server**:
   ```bash
   npm start
   ```
   The server will run on http://localhost:3001

3. **Open the Application**:
   Open `index.html` in your browser. The React app will load and connect to the backend.

## Usage

### User Registration
1. Enter email and password
2. Click "Register"
3. Wait for admin approval (status changes to "APPROVED")

### Admin Approval
1. Switch to "Admin Panel"
2. Approve pending users
3. Send OTP to approved users

### OTP Verification
1. Enter email and OTP
2. Click "Verify OTP"
3. Successful login message appears

### Admin Panel
- View all users
- Approve pending users
- Send OTP to users

## API Endpoints

- `POST /api/register` - Register new user
- `POST /api/verify-otp` - Verify OTP
- `GET /api/admin/users` - Get all users (admin only)
- `POST /api/admin/approve-user/:id` - Approve user (admin only)
- `POST /api/admin/send-otp/:id` - Send OTP to user (admin only)

## System Flow

1. User registers → Status: PENDING_APPROVAL
2. Admin approves → Status: APPROVED
3. Admin sends OTP → OTP generated and stored
4. User verifies OTP → Login successful

## Notes

- Data is stored in memory and will be lost on server restart
- Admin API key is hardcoded as 'ADMIN_KEY' for demo
- OTP is 6-digit random number
- No persistent database is used

## Troubleshooting

- Ensure Node.js is installed
- Check that port 3001 is available
- Verify all dependencies are installed
- Open browser console for frontend errors
- Check server logs for backend errors

## Security Notes

This is a demo system. In production:
- Use a real database
- Implement proper JWT authentication
- Add input validation and sanitization
- Use HTTPS
- Secure admin endpoints properly
