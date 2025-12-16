import { atom, computed } from 'nanostores';
import { persistentAtom } from '@nanostores/persistent';

// Tipos
export interface User {
  id: string;
  name: string;
  email: string;
  role: 'admin' | 'user';
}

// Store persistente para el token
export const authToken = persistentAtom<string | null>('auth_token', null, {
  encode: JSON.stringify,
  decode: JSON.parse,
});

// Store persistente para el usuario
export const currentUser = persistentAtom<User | null>('user', null, {
  encode: JSON.stringify,
  decode: JSON.parse,
});

// Store para estado de carga
export const isLoading = atom<boolean>(false);

// Computed para verificar si está autenticado
export const isAuthenticated = computed(authToken, (token) => token !== null);

// Computed para verificar si es admin
export const isAdmin = computed(currentUser, (user) => user?.role === 'admin');

// Acciones
export const authActions = {
  // Establecer usuario y token
  setAuth(token: string, user: User) {
    authToken.set(token);
    currentUser.set(user);
  },

  // Limpiar autenticación
  clearAuth() {
    authToken.set(null);
    currentUser.set(null);
  },

  // Actualizar usuario
  setUser(user: User) {
    currentUser.set(user);
  },

  // Establecer loading
  setLoading(loading: boolean) {
    isLoading.set(loading);
  },
};
