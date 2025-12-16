// Tipos de datos
export interface Product {
  id: string;
  name: string;
  description: string;
  price: number;
  image_url: string;
  created_at?: string;
}

export interface Comment {
  id: string;
  user_id: string;
  product_id: string;
  content: string;
  user?: {
    name: string;
    email: string;
  };
  created_at?: string;
}

export interface Favorite {
  id: string;
  user_id: string;
  product_id: string;
  product?: Product;
  created_at?: string;
}

// Constantes
export const API_URL = import.meta.env.PUBLIC_API_URL || 'http://localhost:8000/api';

// Placeholder para imágenes (SVG inline)
export const PLACEHOLDER_IMAGE = 'data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%22400%22 height=%22300%22%3E%3Crect width=%22400%22 height=%22300%22 fill=%22%23e5e7eb%22/%3E%3Ctext x=%2250%25%22 y=%2250%25%22 dominant-baseline=%22middle%22 text-anchor=%22middle%22 font-family=%22Arial%22 font-size=%2224%22 fill=%22%236b7280%22%3ESin Imagen%3C/text%3E%3C/svg%3E';

// Validaciones
export const validateEmail = (email: string): boolean => {
  const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  return re.test(email);
};

export const validatePassword = (password: string): boolean => {
  return password.length >= 8;
};

export const validateComment = (content: string): boolean => {
  return content.length > 0 && content.length <= 200;
};

// Formateo
export const formatPrice = (price: number): string => {
  return new Intl.NumberFormat('es-ES', {
    style: 'currency',
    currency: 'USD',
  }).format(price);
};

export const formatDate = (dateString: string): string => {
  const date = new Date(dateString);
  return new Intl.DateTimeFormat('es-ES', {
    year: 'numeric',
    month: 'long',
    day: 'numeric',
  }).format(date);
};

// Manejo de errores
export const handleApiError = (error: any): string => {
  if (error.response?.data?.message) {
    return error.response.data.message;
  }
  if (error.response?.data?.errors) {
    const errors = error.response.data.errors;
    return Object.values(errors).flat().join(', ');
  }
  if (error.message) {
    return error.message;
  }
  return 'Ha ocurrido un error inesperado';
};
