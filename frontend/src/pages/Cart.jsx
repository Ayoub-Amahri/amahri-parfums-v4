import { Link } from 'react-router-dom';
import { useShop } from '../context/ShopContext';
import { money, productStock } from '../data/catalogue';
import { EmptyState, PageHero } from '../components/Products';

export default function Cart() {
  const {
    detailedCart, total, cartCount,
    removeFromCart, updateQuantity
  } = useShop();

  const hasStockIssue = detailedCart.some(
    row => row.quantity > productStock(row.product, row.size)
  );

  return <>
    <PageHero
      eyebrow="Vos envies"
      title="Mon panier"
      description="Vérifiez vos parfums préférés avant de préparer votre commande."
    />

    <div className="container">
      {!detailedCart.length
        ? <div className="section">
            <EmptyState
              title="Votre panier est vide"
              description="Votre prochaine fragrance n’attend que vous."
            />
          </div>
        : <div className="two-column-layout">

          <div>
            <h2 className="panel-heading">
              Articles dans votre panier ({cartCount})
            </h2>

            {detailedCart.map(row => (
              <article className="cart-row" key={`${row.id}-${row.size}`}>

                <Link to={`/product/${row.id}`}>
                  <img src={row.product.image}
                    alt={row.product.name} loading="lazy"/>
                </Link>

                <div>
                  <h3>
                    <Link to={`/product/${row.id}`}>
                      {row.product.name}
                    </Link>
                  </h3>

                  <p className="subline">
                    Format {row.size} ml · {row.product.brand}
                  </p>

                  {row.quantity > productStock(row.product, row.size) &&
                    <p style={{color: '#b52b2b'}}>
                      Stock disponible : {productStock(row.product, row.size)}
                    </p>
                  }

                  <div className="quantity-control">
                    <button type="button"
                      onClick={() => updateQuantity(row.id, row.size, -1)}>
                      −
                    </button>

                    <output>{row.quantity}</output>

                    <button type="button"
                      disabled={row.quantity >= Math.min(
                        99, productStock(row.product, row.size)
                      )}
                      onClick={() => updateQuantity(row.id, row.size, 1)}>
                      +
                    </button>
                  </div>
                </div>

                <div className="cart-right">
                  <span className="cart-price">{money(row.lineTotal)}</span>

                  <button className="text-button" type="button"
                    onClick={() => removeFromCart(row.id, row.size)}>
                    Supprimer
                  </button>
                </div>

              </article>
            ))}
          </div>

          <aside className="summary-box">
            <h2>Votre commande</h2>

            <div className="summary-line">
              <span>Sous-total</span><span>{money(total)}</span>
            </div>

            <div className="summary-line">
              <span>Livraison</span><span>À confirmer</span>
            </div>

            <div className="summary-line strong">
              <span>Total hors livraison</span><span>{money(total)}</span>
            </div>

            {hasStockIssue
              ? <p role="alert" style={{color: '#b52b2b'}}>
                  Stock insuffisant. Modifiez votre panier.
                </p>
              : <Link className="button button-dark" to="/checkout">
                  Continuer la commande
                </Link>
            }

            <Link className="button button-outline" to="/shop"
              style={{marginTop: 10}}>
              Poursuivre mes achats
            </Link>
          </aside>

        </div>}
    </div>
  </>;
}