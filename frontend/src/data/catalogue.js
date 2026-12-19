export let products = [];

export async function loadProducts() {
  const apiUrl = import.meta.env.VITE_API_URL || '/api';

  const response = await fetch(`${apiUrl}/products`);

  if (!response.ok) {
    throw new Error('Impossible de charger les produits');
  }

  const result = await response.json();

  if (!Array.isArray(result.data)) {
    throw new Error('Catalogue invalide');
  }

  products = result.data;
}

export const getProduct = (id) =>
  products.find((product) => product.id === Number(id));

export const money = (value) =>
  `${new Intl.NumberFormat('fr-MA', {
    maximumFractionDigits: 0
  }).format(value)} DH`;

export const productPrice = (product, size = '30') =>
  String(size) === '50' ? product.price50 : product.price30;

export const productStock = (product, size = '30') =>
  Math.max(0, Number(String(size) === '50'
    ? product.stock50
    : product.stock30) || 0);