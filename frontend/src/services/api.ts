import axios from 'axios';

const API_URL = import.meta.env.PUBLIC_API_URL || 'http://localhost:8000/api';

// Crear instancia de axios con configuración base
const api = axios.create({
  baseURL: API_URL,
  headers: {
    'Content-Type': 'application/json',
    'Accept': 'application/json',
  },
  withCredentials: true,
});

// Interceptor para agregar token a todas las peticiones
api.interceptors.request.use(
  (config) => {
    const token = localStorage.getItem('auth_token');
    if (token) {
      config.headers.Authorization = `Bearer ${token}`;
    }
    return config;
  },
  (error) => {
    return Promise.reject(error);
  }
);

// Interceptor para manejar errores de respuesta
api.interceptors.response.use(
  (response) => response,
  (error) => {
    if (error.response?.status === 401) {
      // Token inválido o expirado
      localStorage.removeItem('auth_token');
      localStorage.removeItem('user');
      window.location.href = '/login';
    }
    return Promise.reject(error);
  }
);

// ==================== AUTH ====================

export const authService = {
  // Registrar nuevo usuario
  async register(data: { name: string; email: string; password: string; password_confirmation: string }) {
    const response = await api.post('/auth/register', data);
    return response.data;
  },

  // Iniciar sesión
  async login(email: string, password: string) {
    const response = await api.post('/auth/login', { email, password });
    if (response.data.token) {
      localStorage.setItem('auth_token', response.data.token);
      localStorage.setItem('user', JSON.stringify(response.data.user));
    }
    return response.data;
  },

  // Cerrar sesión
  async logout() {
    try {
      await api.post('/auth/logout');
    } finally {
      localStorage.removeItem('auth_token');
      localStorage.removeItem('user');
    }
  },

  // Obtener usuario actual
  async getUser() {
    const response = await api.get('/auth/user');
    return response.data;
  },

  // Verificar si está autenticado
  isAuthenticated() {
    return !!localStorage.getItem('auth_token');
  },

  // Obtener usuario de localStorage
  getCurrentUser() {
    const userStr = localStorage.getItem('user');
    return userStr ? JSON.parse(userStr) : null;
  },
};

// ==================== PRODUCTOS ====================

export const productService = {
  // Listar todos los productos
  async getAll() {
    const response = await api.get('/products');
    return response.data.products || [];
  },

  // Obtener un producto por ID
  async getById(id: string) {
    const response = await api.get(`/products/${id}`);
    return response.data.product;
  },

  // Crear producto (admin)
  async create(formData: FormData) {
    const response = await api.post('/products', formData, {
      headers: {
        'Content-Type': 'multipart/form-data',
      },
    });
    return response.data.product;
  },

  // Actualizar producto (admin)
  async update(id: string, formData: FormData) {
    // Laravel requiere _method=PUT para form-data
    formData.append('_method', 'PUT');
    
    const response = await api.post(`/products/${id}`, formData, {
      headers: {
        'Content-Type': 'multipart/form-data',
      },
    });
    return response.data.product;
  },

  // Eliminar producto (admin)
  async delete(id: string) {
    const response = await api.delete(`/products/${id}`);
    return response.data;
  },
};

// ==================== FAVORITOS ====================

export const favoriteService = {
  // Listar favoritos del usuario
  async getAll() {
    const response = await api.get('/favorites');
    return response.data.favorites || [];
  },

  // Agregar a favoritos
  async add(productId: string) {
    const response = await api.post('/favorites', { product_id: productId });
    return response.data;
  },

  // Quitar de favoritos
  async remove(productId: string) {
    const response = await api.delete(`/favorites/${productId}`);
    return response.data;
  },

  // Verificar si un producto es favorito
  async isFavorite(productId: string) {
    try {
      const favorites = await this.getAll(); // Ya devuelve array directo
      return Array.isArray(favorites) && favorites.some((fav: any) => fav.product_id === productId);
    } catch {
      return false;
    }
  },
};

// ==================== COMENTARIOS ====================

export const commentService = {
  // Listar comentarios de un producto
  async getByProduct(productId: string) {
    const response = await api.get(`/comments/${productId}`);
    return response.data.comments || [];
  },

  // Crear comentario
  async create(productId: string, content: string) {
    const response = await api.post('/comments', {
      product_id: productId,
      content,
    });
    return response.data.comment;
  },
};

// ==================== API EXTERNA ====================

export const externalService = {
  // Obtener frase motivacional
  async getQuote() {
    const response = await api.get('/external');
    return response.data;
  },

  // Obtener clima (opcional)
  async getWeather() {
    const response = await api.get('/external/weather');
    return response.data;
  },
};

export default api;
