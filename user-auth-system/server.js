const express = require('express');
const cors = require('cors');
// Mocking real security and utility libraries for a self-contained demo
// In a real project, use: const bcrypt = require('bcryptjs');
// In a real project, use: const { nanoid } = require('nanoid');
const bcrypt = {
    hashSync: (password) => `hashed_${password}_securely`,
    compareSync: (password, hash) => hash === `hashed_${password}_securely`
};
const { nanoid } = { nanoid: () => Math.random().toString(36).substring(2, 10) };

const app = express();
const PORT = 3001;
const ADMIN_KEY = 'ADMIN_KEY'; // Hardcoded API key for admin routes
const OTP_VALIDITY_MS = 5 * 60 * 1000; // 5 minutes

// In-Memory User Store (Simulating MongoDB/Firestore Collection)
const users = [];

app.use(cors());
app.use(express.json());

// Helper function to generate a 6-digit numeric OTP
const generateOTP = () => {
    return Math.floor(100000 + Math.random() * 900000).toString();
};

// 1. User Registration: POST /api/register
app.post('/api/register', (req, res) => {
    const { email, password } = req.body;

    if (!email || !password) {
        return res.status(400).send({ message: 'Email and password are required.' });
    }
    if (users.find(u => u.email === email)) {
        return res.status(409).send({ message: 'User already exists.' });
    }

    const newUser = {
        id: nanoid(),
        email: email,
        password_hash: bcrypt.hashSync(password),
        status: 'PENDING_APPROVAL', // Default status as per requirements
        otp_code: null,
        otp_expiry: null,
        token: null // For login token
    };

    users.push(newUser);
    console.log(`[AUTH] New user registered: ${email}. Status: PENDING_APPROVAL.`);
    return res.status(201).send({ message: 'Registration successful. Awaiting admin approval.' });
});

// Admin Authentication Middleware
const adminAuth = (req, res, next) => {
    const apiKey = req.headers['x-api-key'];
    if (apiKey !== ADMIN_KEY) {
        return res.status(403).send({ message: 'Forbidden: Invalid Admin API Key.' });
    }
    next();
};

// Admin Route to fetch all users (for Admin Panel display)
app.get('/api/admin/users', adminAuth, (req, res) => {
    // Return users without their password hashes for security
    const safeUsers = users.map(({ password_hash, ...rest }) => rest);
    return res.json(safeUsers);
});

// 2. Admin Approval: POST /api/admin/approve-user/:userId
app.post('/api/admin/approve-user/:userId', adminAuth, (req, res) => {
    const { userId } = req.params;
    const user = users.find(u => u.id === userId);

    if (!user) {
        return res.status(404).send({ message: 'User not found.' });
    }
    if (user.status !== 'PENDING_APPROVAL') {
        return res.status(400).send({ message: `User status is already ${user.status}.` });
    }

    user.status = 'READY_FOR_OTP';
    console.log(`[ADMIN] User ${user.email} status updated to READY_FOR_OTP.`);
    return res.send({ message: 'User approved. Ready to receive OTP.' });
});

// 3. Admin Manual OTP Send: POST /api/admin/send-otp/:userId
app.post('/api/admin/send-otp/:userId', adminAuth, (req, res) => {
    const { userId } = req.params;
    const user = users.find(u => u.id === userId);

    if (!user) {
        return res.status(404).send({ message: 'User not found.' });
    }
    if (user.status !== 'READY_FOR_OTP') {
        return res.status(400).send({ message: `User status must be READY_FOR_OTP to send OTP (current: ${user.status}).` });
    }

    const otp = generateOTP();
    const expiry = new Date(Date.now() + OTP_VALIDITY_MS);

    user.otp_code = otp;
    user.otp_expiry = expiry;

    // --- MOCK EMAIL LOGGING ---
    console.log(`\n\n--- MOCK EMAIL SENT ---\nTo: ${user.email}\nYour One-Time Password is: ${otp}\n(Valid for 5 minutes)\n-------------------------\n\n`);

    return res.send({ message: `OTP generated and (mock) sent to ${user.email}.` });
});

// 4. User OTP Verification & Final Login: POST /api/verify-otp
app.post('/api/verify-otp', (req, res) => {
    const { email, otp_code } = req.body;
    const user = users.find(u => u.email === email);

    if (!user) {
        return res.status(401).send({ message: 'Invalid credentials or user not found.' });
    }

    // Check status
    if (user.status !== 'READY_FOR_OTP') {
         return res.status(401).send({ message: 'Account is not yet approved or OTP has not been sent.' });
    }

    // Check OTP match
    if (user.otp_code !== otp_code) {
        return res.status(401).send({ message: 'Invalid OTP provided.' });
    }

    // Check expiry
    if (user.otp_expiry && new Date(user.otp_expiry) < new Date()) {
        // Clear expired OTP to prevent retries with same code
        user.otp_code = null;
        user.otp_expiry = null;
        return res.status(401).send({ message: 'OTP expired. Please request a new one from admin.' });
    }

    // SUCCESS: Final verification
    user.status = 'ACTIVE';
    user.otp_code = null;
    user.otp_expiry = null;
    user.token = nanoid(32); // Mock JWT/Session Token

    console.log(`[AUTH] User ${user.email} successfully verified and activated.`);
    return res.send({
        message: 'Verification successful. You are now logged in.',
        user: { id: user.id, email: user.email, status: user.status },
        token: user.token
    });
});

// Start Server
app.listen(PORT, () => {
    console.log(`Backend server running on http://localhost:${PORT}`);
    console.log('--- ADMIN KEY: ADMIN_KEY ---');
    console.log('Use this key in the React Admin Panel for testing.');
});

// Serve the static frontend file for simple testing (assuming index.html/App.jsx setup)
// Note: In a real environment, this is typically handled by a separate web server (like webpack-dev-server or Nginx)
app.get('/', (req, res) => {
    res.send("Backend is running. Please run the React frontend (App.jsx) separately and ensure it calls the API at http://localhost:3001.");
});
