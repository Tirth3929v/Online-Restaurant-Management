import React, { useState, useEffect } from 'react';

const API_BASE = 'http://localhost:3001';

function App() {
  const [email, setEmail] = useState('');
  const [password, setPassword] = useState('');
  const [otp, setOtp] = useState('');
  const [view, setView] = useState('register'); // 'register', 'verify', 'admin'
  const [message, setMessage] = useState('');
  const [users, setUsers] = useState([]);

  useEffect(() => {
    if (view === 'admin') {
      fetchUsers();
    }
  }, [view]);

  const fetchUsers = async () => {
    try {
      const response = await fetch(`${API_BASE}/api/admin/users`, {
        headers: { 'x-api-key': 'ADMIN_KEY' }
      });
      const data = await response.json();
      setUsers(data);
    } catch (error) {
      console.error('Error fetching users:', error);
    }
  };

  const handleRegister = async (e) => {
    e.preventDefault();
    try {
      const response = await fetch(`${API_BASE}/api/register`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ email, password })
      });
      const data = await response.json();
      setMessage(data.message);
      if (response.ok) {
        setView('verify');
      }
    } catch (error) {
      setMessage('Registration failed');
    }
  };

  const handleVerifyOtp = async (e) => {
    e.preventDefault();
    try {
      const response = await fetch(`${API_BASE}/api/verify-otp`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ email, otp_code: otp })
      });
      const data = await response.json();
      setMessage(data.message);
      if (response.ok) {
        alert('Login successful!');
        // Reset form
        setEmail('');
        setPassword('');
        setOtp('');
        setView('register');
      }
    } catch (error) {
      setMessage('Verification failed');
    }
  };

  const handleApproveUser = async (userId) => {
    try {
      const response = await fetch(`${API_BASE}/api/admin/approve-user/${userId}`, {
        method: 'POST',
        headers: { 'x-api-key': 'ADMIN_KEY' }
      });
      const data = await response.json();
      setMessage(data.message);
      fetchUsers();
    } catch (error) {
      setMessage('Approval failed');
    }
  };

  const handleSendOtp = async (userId) => {
    try {
      const response = await fetch(`${API_BASE}/api/admin/send-otp/${userId}`, {
        method: 'POST',
        headers: { 'x-api-key': 'ADMIN_KEY' }
      });
      const data = await response.json();
      setMessage(data.message);
      fetchUsers();
    } catch (error) {
      setMessage('OTP send failed');
    }
  };

  return (
    <div className="min-h-screen bg-gray-100 flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
      <div className="max-w-md w-full space-y-8">
        <div>
          <h2 className="mt-6 text-center text-3xl font-extrabold text-gray-900">
            {view === 'register' && 'User Registration'}
            {view === 'verify' && 'OTP Verification'}
            {view === 'admin' && 'Admin Panel'}
          </h2>
        </div>

        {message && (
          <div className="bg-blue-100 border border-blue-400 text-blue-700 px-4 py-3 rounded">
            {message}
          </div>
        )}

        {view === 'register' && (
          <form className="mt-8 space-y-6" onSubmit={handleRegister}>
            <div className="rounded-md shadow-sm -space-y-px">
              <div>
                <input
                  id="email"
                  name="email"
                  type="email"
                  required
                  className="appearance-none rounded-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-t-md focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 focus:z-10 sm:text-sm"
                  placeholder="Email address"
                  value={email}
                  onChange={(e) => setEmail(e.target.value)}
                />
              </div>
              <div>
                <input
                  id="password"
                  name="password"
                  type="password"
                  required
                  className="appearance-none rounded-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-b-md focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 focus:z-10 sm:text-sm"
                  placeholder="Password"
                  value={password}
                  onChange={(e) => setPassword(e.target.value)}
                />
              </div>
            </div>

            <div>
              <button
                type="submit"
                className="group relative w-full flex justify-center py-2 px-4 border border-transparent text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
              >
                Register
              </button>
            </div>
          </form>
        )}

        {view === 'verify' && (
          <form className="mt-8 space-y-6" onSubmit={handleVerifyOtp}>
            <div className="rounded-md shadow-sm -space-y-px">
              <div>
                <input
                  id="email-verify"
                  name="email"
                  type="email"
                  required
                  className="appearance-none rounded-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-t-md focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 focus:z-10 sm:text-sm"
                  placeholder="Email address"
                  value={email}
                  onChange={(e) => setEmail(e.target.value)}
                />
              </div>
              <div>
                <input
                  id="otp"
                  name="otp"
                  type="text"
                  required
                  className="appearance-none rounded-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-b-md focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 focus:z-10 sm:text-sm"
                  placeholder="Enter 6-digit OTP"
                  value={otp}
                  onChange={(e) => setOtp(e.target.value)}
                />
              </div>
            </div>

            <div>
              <button
                type="submit"
                className="group relative w-full flex justify-center py-2 px-4 border border-transparent text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
              >
                Verify OTP
              </button>
            </div>
          </form>
        )}

        {view === 'admin' && (
          <div className="mt-8">
            <div className="space-y-4">
              {users.filter(user => user.status === 'PENDING_APPROVAL').map(user => (
                <div key={user.id} className="bg-white p-4 rounded-lg shadow">
                  <p className="text-sm font-medium text-gray-900">{user.email}</p>
                  <p className="text-sm text-gray-500">Status: {user.status}</p>
                  <div className="mt-2 space-x-2">
                    <button
                      onClick={() => handleApproveUser(user.id)}
                      className="inline-flex items-center px-3 py-1 border border-transparent text-xs font-medium rounded text-white bg-green-600 hover:bg-green-700"
                    >
                      Approve User
                    </button>
                    <button
                      onClick={() => handleSendOtp(user.id)}
                      className="inline-flex items-center px-3 py-1 border border-transparent text-xs font-medium rounded text-white bg-blue-600 hover:bg-blue-700"
                    >
                      Send OTP
                    </button>
                  </div>
                </div>
              ))}
            </div>
          </div>
        )}

        <div className="mt-6 text-center">
          {view === 'register' && (
            <button
              onClick={() => setView('verify')}
              className="text-indigo-600 hover:text-indigo-500"
            >
              Already registered? Verify OTP
            </button>
          )}
          {view === 'verify' && (
            <button
              onClick={() => setView('register')}
              className="text-indigo-600 hover:text-indigo-500"
            >
              Back to Register
            </button>
          )}
          {(view === 'register' || view === 'verify') && (
            <div className="mt-2">
              <button
                onClick={() => setView('admin')}
                className="text-gray-600 hover:text-gray-500"
              >
                Admin Panel
              </button>
            </div>
          )}
          {view === 'admin' && (
            <button
              onClick={() => setView('register')}
              className="text-indigo-600 hover:text-indigo-500"
            >
              Back to User Registration
            </button>
          )}
        </div>
      </div>
    </div>
  );
}

export default App;
