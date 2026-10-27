import { getImageUrl } from "../utils/imageUrl";

function DestinationList({ destinations, loading, onSelectDestination }) {
  if (loading) {
    return <p className="loading-message">Chargement des destinations...</p>;
  }

  if (destinations.length === 0) {
    return <p>Aucune destination disponible.</p>;
  }

  return (
    <section className="listing-section" id="destinations">
      <h2>Nos destinations</h2>

      <div className="card-grid">
        {destinations.map((destination) => (
          <article className="travel-card" key={destination.id}>
            {destination.image && (
              <img
                className="card-image"
                src={getImageUrl(destination.image)}
                alt={destination.name}
              />
            )}

            <div className="card-content">
              <h3>{destination.name}</h3>
              <p>{destination.description}</p>
              <p className="card-count">
                {destination.trips_count ?? 0} programme(s) disponible(s)
              </p>

              <button
                className="primary-button"
                type="button"
                onClick={() => onSelectDestination(destination)}
              >
                Voir les programmes →
              </button>
            </div>
          </article>
        ))}
      </div>
    </section>
  );
}

export default DestinationList;