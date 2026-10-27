import { useState } from "react";
import { Link } from "react-router-dom";
import { getImageUrl } from "../utils/imageUrl";
import { api } from "../utils/api";
import { useAuth } from "../context/AuthContext";

function createEmptyTraveler() {
  return {
    first_name: "",
    last_name: "",
    date_of_birth: "",
    nationality: "",
  };
}

function formatDate(dateValue) {
  if (!dateValue) return "Non précisée";

  const datePart = String(dateValue).slice(0, 10);
  const date = new Date(`${datePart}T12:00:00`);

  if (Number.isNaN(date.getTime())) return "Date non disponible";

  return new Intl.DateTimeFormat("fr-FR", {
    day: "numeric",
    month: "long",
    year: "numeric",
  }).format(date);
}

function getProgramDays(program) {
  if (!program) return [];

  return program
    .split(/\r?\n/)
    .map((line) => line.trim())
    .filter(Boolean)
    .map((line, index) => {
      const match = line.match(/^(Jour\s*\d+)\s*:\s*(.*)$/i);

      return {
        day: match?.[1] || `Étape ${index + 1}`,
        description: match?.[2] || line,
      };
    });
}

function TripDetails({ trip, destination, onBack }) {
  const images = trip.images ?? [];
  const programDays = getProgramDays(trip.program);
  const { user, loading: authLoading } = useAuth();

  const [contactPhone, setContactPhone] = useState("");
  const [travelers, setTravelers] = useState([createEmptyTraveler()]);
  const [notes, setNotes] = useState("");
  const [bookingMessage, setBookingMessage] = useState("");
  const [bookingError, setBookingError] = useState("");
  const [bookingLoading, setBookingLoading] = useState(false);

  const maximumTravelers = Math.max(
    1,
    Math.min(20, Number(trip.capacity) || 20)
  );

  function handleTravelerCountChange(event) {
    const count = Math.max(
      1,
      Math.min(maximumTravelers, Number(event.target.value) || 1)
    );

    setTravelers((currentTravelers) =>
      Array.from(
        { length: count },
        (_, index) => currentTravelers[index] || createEmptyTraveler()
      )
    );
  }

  function handleTravelerChange(index, event) {
    const { name, value } = event.target;

    setTravelers((currentTravelers) =>
      currentTravelers.map((traveler, travelerIndex) =>
        travelerIndex === index
          ? { ...traveler, [name]: value }
          : traveler
      )
    );
  }

  async function handleBooking(event) {
    event.preventDefault();
    setBookingMessage("");
    setBookingError("");
    setBookingLoading(true);

    try {
      const token = localStorage.getItem("travel_token");

      const data = await api("/bookings", {
        method: "POST",
        token,
        body: {
          trip_id: trip.id,
          contact_phone: contactPhone,
          travelers,
          notes,
        },
      });

      setBookingMessage(
        data.message || "Votre demande de réservation a été envoyée."
      );
      setContactPhone("");
      setTravelers([createEmptyTraveler()]);
      setNotes("");
    } catch (error) {
      setBookingError(error.message);
    } finally {
      setBookingLoading(false);
    }
  }

  return (
    <main className="trip-page">
      <button className="trip-back-button" type="button" onClick={onBack}>
        <span aria-hidden="true">←</span> Retour aux programmes
      </button>

      <section className="trip-hero">
        <video className="trip-hero-video" autoPlay muted loop playsInline preload="none" poster={trip.image ? getImageUrl(trip.image) : undefined} aria-hidden="true">
          <source src="https://videos.pexels.com/video-files/3573958/3573958-hd_1920_1080_30fps.mp4" type="video/mp4" />
        </video>
        {trip.image && (
          <img
            className="trip-hero-image"
            src={getImageUrl(trip.image)}
            alt={trip.title}
          />
        )}

        <div className="trip-hero-shade" />

        <div className="trip-hero-content">
          <p className="trip-eyebrow">{destination.name}</p>
          <h1>{trip.title}</h1>
          <p className="trip-hero-description">
            {trip.description || "Découvrez ce programme de voyage."}
          </p>

          <div className="trip-hero-facts">
            <span>◷ {trip.duration_days} jours</span>
            <span>Départ : {formatDate(trip.departure_date)}</span>
            <span>
              {Number(trip.price_per_person).toLocaleString("fr-FR")} DH /
              personne
            </span>
          </div>
        </div>
      </section>

      <div className="trip-layout">
        <div className="trip-main-column">
          <section className="trip-panel">
            <div className="trip-section-heading">
              <span className="trip-section-kicker">Votre séjour</span>
              <h2>Le programme du voyage</h2>
              <p>Les étapes prévues, jour après jour.</p>
            </div>

            {programDays.length > 0 ? (
              <ol className="program-timeline">
                {programDays.map((item, index) => (
                  <li className="program-day" key={`${item.day}-${index}`}>
                    <span className="program-day-marker">{index + 1}</span>
                    <div className="program-day-card">
                      <span className="program-day-label">{item.day}</span>
                      <p>{item.description}</p>
                    </div>
                  </li>
                ))}
              </ol>
            ) : (
              <p className="trip-muted">
                Le programme détaillé sera bientôt disponible.
              </p>
            )}
          </section>

          <section className="trip-panel">
            <div className="trip-section-heading">
              <span className="trip-section-kicker">À savoir</span>
              <h2>Services du voyage</h2>
            </div>

            <div className="trip-services-grid">
              <article className="trip-service-card">
                <span className="trip-service-icon" aria-hidden="true">✓</span>
                <div>
                  <h3>Inclus</h3>
                  <p>{trip.included_services || "Informations à confirmer."}</p>
                </div>
              </article>

              <article className="trip-service-card trip-service-excluded">
                <span className="trip-service-icon" aria-hidden="true">−</span>
                <div>
                  <h3>Non inclus</h3>
                  <p>{trip.excluded_services || "Informations à confirmer."}</p>
                </div>
              </article>
            </div>
          </section>

          <section className="trip-panel">
            <div className="trip-section-heading">
              <span className="trip-section-kicker">Votre hébergement</span>
              <h2>{trip.hotel_name || "Hébergement prévu"}</h2>
            </div>

            <div className="trip-hotel-card">
              {trip.hotel_image ? (
                <img
                  src={getImageUrl(trip.hotel_image)}
                  alt={trip.hotel_name || "Hébergement"}
                />
              ) : (
                <div className="trip-hotel-placeholder">Hébergement</div>
              )}

              <div className="trip-hotel-copy">
                <p>
                  {trip.hotel_description ||
                    trip.accommodation ||
                    "Les détails de l’hébergement seront bientôt disponibles."}
                </p>
              </div>
            </div>
          </section>

          {images.length > 0 && (
            <section className="trip-panel">
              <div className="trip-section-heading">
                <span className="trip-section-kicker">En images</span>
                <h2>Galerie du voyage</h2>
              </div>

              <div className="trip-gallery">
                {images.map((image) => (
                  <figure key={image.id}>
                    <img
                      src={getImageUrl(image.image)}
                      alt={image.alt_text || trip.title}
                    />
                    {image.alt_text && <figcaption>{image.alt_text}</figcaption>}
                  </figure>
                ))}
              </div>
            </section>
          )}
        </div>

        <aside className="trip-side-column">
          <section className="trip-summary-card">
            <span className="trip-section-kicker">Résumé du séjour</span>
            <h2>Informations pratiques</h2>

            <dl className="trip-summary-list">
              <div>
                <dt>Destination</dt>
                <dd>{destination.name}</dd>
              </div>
              <div>
                <dt>Départ</dt>
                <dd>{formatDate(trip.departure_date)}</dd>
              </div>
              <div>
                <dt>Retour</dt>
                <dd>{formatDate(trip.return_date)}</dd>
              </div>
              <div>
                <dt>Durée</dt>
                <dd>{trip.duration_days} jours</dd>
              </div>
              <div>
                <dt>Transport</dt>
                <dd>{trip.transport || "À confirmer"}</dd>
              </div>
              <div>
                <dt>Places disponibles</dt>
                <dd>{trip.capacity ?? "À confirmer"}</dd>
              </div>
            </dl>

            <div className="trip-price">
              <span>À partir de</span>
              <strong>
                {Number(trip.price_per_person).toLocaleString("fr-FR")} DH
              </strong>
              <span>par personne</span>
            </div>
          </section>

          <section className="trip-booking-card">
            <span className="trip-section-kicker">Prêt à partir ?</span>
            <h2>Demander une réservation</h2>

            {authLoading ? (
              <p className="trip-muted">Vérification de votre compte...</p>
            ) : !user ? (
              <p className="trip-login-message">
                Connectez-vous pour envoyer une demande de réservation.
                <Link to="/login"> Se connecter</Link>
              </p>
            ) : (
              <form className="trip-booking-form" onSubmit={handleBooking}>
                <div className="trip-user-summary">
                  <strong>{user.name}</strong>
                  <span>{user.email}</span>
                </div>

                <label htmlFor="contact-phone">Numéro de téléphone</label>
                <input
                  id="contact-phone"
                  type="tel"
                  autoComplete="tel"
                  value={contactPhone}
                  onChange={(event) => setContactPhone(event.target.value)}
                  required
                />

                <label htmlFor="traveler-count">Nombre de voyageurs</label>
                <input
                  id="traveler-count"
                  type="number"
                  min="1"
                  max={maximumTravelers}
                  value={travelers.length}
                  onChange={handleTravelerCountChange}
                  required
                />

                {travelers.map((traveler, index) => (
                  <fieldset className="trip-traveler-fields" key={index}>
                    <legend>Voyageur {index + 1}</legend>

                    <label htmlFor={`first-name-${index}`}>Prénom</label>
                    <input
                      id={`first-name-${index}`}
                      name="first_name"
                      value={traveler.first_name}
                      onChange={(event) => handleTravelerChange(index, event)}
                      required
                    />

                    <label htmlFor={`last-name-${index}`}>Nom</label>
                    <input
                      id={`last-name-${index}`}
                      name="last_name"
                      value={traveler.last_name}
                      onChange={(event) => handleTravelerChange(index, event)}
                      required
                    />

                    <label htmlFor={`birth-date-${index}`}>
                      Date de naissance
                    </label>
                    <input
                      id={`birth-date-${index}`}
                      type="date"
                      name="date_of_birth"
                      value={traveler.date_of_birth}
                      onChange={(event) => handleTravelerChange(index, event)}
                      required
                    />

                    <label htmlFor={`nationality-${index}`}>Nationalité</label>
                    <input
                      id={`nationality-${index}`}
                      name="nationality"
                      value={traveler.nationality}
                      onChange={(event) => handleTravelerChange(index, event)}
                      required
                    />
                  </fieldset>
                ))}

                <label htmlFor="booking-notes">Remarque (facultatif)</label>
                <textarea
                  id="booking-notes"
                  value={notes}
                  onChange={(event) => setNotes(event.target.value)}
                />

                <div className="trip-total">
                  <span>Total estimé</span>
                  <strong>
                    {(
                      Number(trip.price_per_person) * travelers.length
                    ).toLocaleString("fr-FR")}{" "}
                    DH
                  </strong>
                </div>

                {bookingError && (
                  <p className="trip-form-error" role="alert">
                    {bookingError}
                  </p>
                )}

                {bookingMessage && (
                  <p className="trip-form-success" role="status">
                    {bookingMessage}
                  </p>
                )}

                <button
                  className="trip-submit-button"
                  type="submit"
                  disabled={bookingLoading}
                >
                  {bookingLoading
                    ? "Envoi en cours..."
                    : "Envoyer ma demande"}
                </button>
              </form>
            )}
          </section>
        </aside>
      </div>
    </main>
  );
}

export default TripDetails;