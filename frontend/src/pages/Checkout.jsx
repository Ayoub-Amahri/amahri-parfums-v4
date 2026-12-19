import { useState, useRef } from 'react';
import { Link } from 'react-router-dom';
import { useShop } from '../context/ShopContext';
import { money, productStock } from '../data/catalogue';
import { EmptyState, PageHero } from '../components/Products';

const PHONE = '212609180234';

const API_URL = (import.meta.env.VITE_API_URL || '/api')
  .replace(/\/$/, '');

export default function Checkout() {
  const { detailedCart, total, clearCart } = useShop();

  const [fields, setFields] = useState({
    name: '',
    phone: '',
    city: '',
    address: '',
  });

  const [success, setSuccess] = useState(null);
  const [loading, setLoading] = useState(false);
  const [error, setError] = useState('');
  const submitting = useRef(false);

  const hasStockIssue = detailedCart.some(
    row => row.quantity > productStock(row.product, row.size)
  );

  function update(event) {
    setFields(current => ({
      ...current,
      [event.target.name]: event.target.value,
    }));
    setError('');
  }

  async function submit(event) {
    event.preventDefault();

    if (submitting.current || success || !detailedCart.length) return;

    if (hasStockIssue) {
      setError('Stock insuffisant. Modifiez votre panier.');
      return;
    }

    submitting.current = true;
    setLoading(true);
    setError('');

    try {
      const response = await fetch(`${API_URL}/orders`, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          Accept: 'application/json',
        },
        body: JSON.stringify({
          ...fields,
          items: detailedCart.map(row => ({
            product_id: row.id,
            size_ml: Number(row.size),
            quantity: row.quantity,
          })),
        }),
      });

      const result = await response.json();

      if (!response.ok) {
        throw new Error(
          response.status === 422
            ? (result.errors?.items?.[0] || result.message ||
                'Veuillez vérifier votre commande.')
            : response.status === 429
              ? 'Veuillez patienter avant une nouvelle demande.'
              : 'Impossible d’enregistrer la demande.'
        );
      }

      const lines = [
        'Bonjour, je souhaite confirmer une commande AMAHRI.',
        '',
        `Référence : ${result.reference}`,
        `Client : ${fields.name}`,
        `Téléphone : ${fields.phone}`,
        `Ville : ${fields.city}`,
        `Adresse : ${fields.address}`,
        '',
        'Produits :',
        ...result.items.map(item =>
          `- ${item.product_name} | ${item.size_ml} ml | Quantité ${item.quantity} | ${money(item.line_total)}`
        ),
        '',
        `Total hors livraison : ${money(result.subtotal)}`,
        'Merci de confirmer la commande et les frais de livraison.',
      ];

      setSuccess({
        reference: result.reference,
        subtotal: result.subtotal,
        link: `https://wa.me/${PHONE}?text=${encodeURIComponent(lines.join('\n'))}`
      });

      clearCart();

    } catch (err) {
      setError(err.message || 'Une erreur est survenue.');
    } finally {
      setLoading(false);
      submitting.current = false;
    }
  }

  if (success) {
    return <>
      <PageHero
        eyebrow="Votre commande"
        title="Demande enregistrée"
        description="Votre demande a bien été enregistrée."
      />

      <div className="container section">
        <div className="form-panel">
          <h2>Merci pour votre commande !</h2>

          <p>Référence : {success.reference}</p>
          <p>Total hors livraison : {money(success.subtotal)}</p>

          <a className="button button-dark button-block"
            href={success.link}
            target="_blank"
            rel="noopener noreferrer">
            Continuer sur WhatsApp ↗
          </a>

          <a className="button button-outline button-block"
            href="/shop" style={{marginTop: 15}}>
            Retour à la boutique
          </a>
        </div>
      </div>
    </>;
  }

  return <>
    <PageHero
      eyebrow="Votre commande"
      title="Finaliser la demande"
      description="Enregistrez votre demande et confirmez-la via WhatsApp."
    />

    <div className="container">

      {!detailedCart.length
        ? <section className="section">
            <EmptyState
              title="Votre panier est vide"
              description="Ajoutez d’abord un parfum à votre panier."
            />
          </section>

        : <div className="two-column-layout">

          <form className="form-panel" onSubmit={submit}>
            <h2 className="panel-heading">Vos coordonnées</h2>

            <div className="form-row">
              <div className="field">
                <label htmlFor="name">Nom complet *</label>
                <input id="name" name="name" required
                  maxLength={100}
                  autoComplete="name"
                  value={fields.name}
                  onChange={update}
                  disabled={loading}/>
              </div>

              <div className="field">
                <label htmlFor="phone">Téléphone *</label>
                <input id="phone" name="phone" type="tel" required
                  minLength={9} maxLength={20}
                  autoComplete="tel"
                  value={fields.phone}
                  onChange={update}
                  disabled={loading}/>
              </div>
            </div>

            <div className="form-row">
              <div className="field">
                <label htmlFor="city">Ville *</label>
                <input id="city" name="city" required
                  maxLength={100}
                  value={fields.city}
                  onChange={update}
                  disabled={loading}/>
              </div>

              <div className="field">
                <label htmlFor="address">Adresse *</label>
                <input id="address" name="address" required
                  maxLength={200}
                  value={fields.address}
                  onChange={update}
                  disabled={loading}/>
              </div>
            </div>

            {hasStockIssue && <p role="alert" style={{color: '#b52b2b'}}>
              Stock insuffisant. <Link to="/cart">Modifier le panier</Link>
            </p>}

            <button className="button button-dark button-block"
              type="submit"
              disabled={loading || hasStockIssue}>
              {loading ? 'Enregistrement...' : 'Enregistrer ma demande'}
            </button>

            <p className="form-help">
              Vos coordonnées sont enregistrées pour traiter votre demande.
              Aucun paiement en ligne.
            </p>

            {error && <p role="alert" className="form-feedback">
              {error}
            </p>}

          </form>

          <aside className="summary-box">
            <h2>Récapitulatif</h2>

            <div className="checkout-items">
              {detailedCart.map(row =>
                <div className="checkout-item"
                  key={`${row.id}-${row.size}`}>
                  <span>
                    {row.product.name} · {row.size} ml × {row.quantity}
                  </span>
                  <strong>{money(row.lineTotal)}</strong>
                </div>
              )}
            </div>

            <div className="summary-line">
              <span>Livraison</span><span>À confirmer</span>
            </div>

            <div className="summary-line strong">
              <span>Total hors livraison</span>
              <span>{money(total)}</span>
            </div>

            <Link to="/cart" className="text-link">
              Modifier le panier ↗
            </Link>
          </aside>

        </div>}

    </div>
  </>;
}