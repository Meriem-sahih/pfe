import { getImageUrl } from "../utils/imageUrl";

function formatDate(dateValue) {
  if (!dateValue) return "À confirmer";

  const date = new Date(`${String(dateValue).slice(0, 10)}T12:00:00`);
  if (Number.isNaN(date.getTime())) return "À confirmer";

  return new Intl.DateTimeFormat("fr-FR", {
    day: "numeric",
    month: "short",
    year: "numeric",
  }).format(date);
}

function TripList({ destination, onSelectTrip, onBack }) {
  return (
    <section className="listing-section programs-page">
      <div className="programs-hero">
        <video
          className="programs-hero-video"
          autoPlay
          muted
          loop
          playsInline
          preload="none"
          poster={destination.image ? getImageUrl(destination.image) : undefined}
          aria-hidden="true"
        >
          <source
            src="https://videos.pexels.com/video-files/3573958/3573958-hd_1920_1080_30fps.mp4"
            type="video/mp4"
          />
        </video>
        {destination.image && (
          <img
            className="programs-hero-image"
            src={getImageUrl(destination.image)}
            alt=""
          />
        )}
        <div className="programs-hero-shade" />
        <div className="programs-hero-content">
          <button className="programs-back-button" type="button" onClick={onBack}>
            <span aria-hidden="true">←</span> Retour aux destinations
          </button>
          <p className="programs-eyebrow">Nos idées de voyage</p>
          <h1>Programmes en {destination.name}</h1>
          {destination.description && <p>{destination.description}</p>}
        </div>
      </div>

      <div className="programs-heading">
        <div>
          <span className="trip-section-kicker">Choisissez votre séjour</span>
          <h2>Les programmes disponibles</h2>
        </div>
        <span className="programs-count">
          {destination.trips.length} programme{destination.trips.length > 1 ? "s" : ""}
        </span>
      </div>

      {destination.trips.length === 0 ? (
        <p className="programs-empty">Aucun programme n'est disponible pour cette destination.</p>
      ) : (
        <div className="program-card-grid">
          {destination.trips.map((trip, index) => (
            <article
              className="program-card"
              key={trip.id}
              style={{ "--card-order": index }}
            >
              <div className="program-card-media">
                {trip.image ? (
                  <img src={getImageUrl(trip.image)} alt={trip.title} />
                ) : (
                  <div className="program-card-placeholder" aria-hidden="true">✦</div>
                )}
                <span className="program-card-duration">
                  {trip.duration_days} jours
                </span>
                <div className="program-card-image-shade" />
                <h3>{trip.title}</h3>
              </div>

              <div className="program-card-content">
                <p className="program-card-description">
                  {trip.description || "Découvrez tous les détails de ce séjour."}
                </p>
                <div className="program-card-dates">
                  <span><small>Départ</small>{formatDate(trip.departure_date)}</span>
                  <span><small>Retour</small>{formatDate(trip.return_date)}</span>
                </div>
                <div className="program-card-footer">
                  <p className="program-card-price">
                    <small>À partir de</small>
                    <strong>{Number(trip.price_per_person).toLocaleString("fr-FR")} DH</strong>
                    <small>par personne</small>
                  </p>
                  <button
                    className="primary-button"
                    type="button"
                    onClick={() => onSelectTrip(trip)}
                  >
                    Voir le programme <span aria-hidden="true">→</span>
                  </button>
                </div>
              </div>
            </article>
          ))}
        </div>
      )}
    </section>
  );
}

export default TripList;

