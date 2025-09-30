import axios from 'axios';

const API = '/api/admin';

export default {
  async getPendingUsers() {
    return axios.get(`${API}/user-requests`);
  },
  async approveUser(userId) {
    return axios.post(`${API}/user-requests/${userId}/approve`);
  },
  async rejectUser(userId) {
    return axios.post(`${API}/user-requests/${userId}/reject`);
  }
};
