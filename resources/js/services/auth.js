import api from './api';

export async function login(credentials) {
  const response = await api.post('/login', credentials);
  const token = response.data.token;
  localStorage.setItem('token', token);
  api.defaults.headers.common['Authorization'] = `Bearer ${token}`;
  return response;
}

export async function logout() {
  await api.post('/logout');
  localStorage.removeItem('token');
  delete api.defaults.headers.common['Authorization'];
}
