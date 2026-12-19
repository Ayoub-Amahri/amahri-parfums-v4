import { loadProducts } from './data/catalogue';
import './style.css';

async function startApp() {
  const root = document.getElementById('root');

  root.textContent = 'Chargement du catalogue...';

  try {
    await loadProducts();

    await import('./AppEntry.jsx');
  } catch (error) {
    console.error(error);

    root.textContent =
      'Impossible de charger le catalogue. Vérifiez le serveur Laravel et actualisez la page.';
  }
}

startApp();