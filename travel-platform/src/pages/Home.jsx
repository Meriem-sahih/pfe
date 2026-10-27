import { useEffect, useState } from "react";
import DestinationList from "../components/DestinationList";
import TripList from "../components/TripList";
import TripDetails from "../components/TripDetails";

function Home() {
  const [destinations, setDestinations] = useState([]);
  const [selectedDestination, setSelectedDestination] = useState(null);
  const [selectedTrip, setSelectedTrip] = useState(null);
  const [loadingDestinations, setLoadingDestinations] = useState(true);
  const [loadingPrograms, setLoadingPrograms] = useState(false);
  const [error, setError] = useState("");

  useEffect(() => {
    fetch("http://127.0.0.1:8000/api/destinations")
      .then((response) => {
        if (!response.ok) {
          throw new Error("Erreur lors du chargement des destinations.");
        }

        return response.json();
      })
      .then((data) => setDestinations(data))
      .catch((error) => setError(error.message))
      .finally(() => setLoadingDestinations(false));
  }, []);

  async function handleSelectDestination(destination) {
    setSelectedDestination(null);
    setSelectedTrip(null);
    setError("");
    setLoadingPrograms(true);

    try {
      const response = await fetch(
        `http://127.0.0.1:8000/api/destinations/${destination.slug}`
      );

      if (!response.ok) {
        throw new Error("Erreur lors du chargement des programmes.");
      }

      const data = await response.json();
      setSelectedDestination(data);
    } catch (error) {
      setError(error.message);
    } finally {
      setLoadingPrograms(false);
    }
  }

  return (
    <main>
      {!selectedDestination && !selectedTrip && (
        <section className="hero">
          <div className="hero-content">
            <p className="eyebrow">VOTRE PROCHAINE AVENTURE COMMENCE ICI</p>
            <h1>Découvrez le monde</h1>
            <p>Des destinations uniques, des expériences inoubliables.</p>
          </div>
        </section>
      )}

      <div className="page-content">
        {error && (
          <p className="error-message" role="alert">
            {error}
          </p>
        )}

        {!selectedDestination && !selectedTrip && (
          <DestinationList
            destinations={destinations}
            loading={loadingDestinations}
            onSelectDestination={handleSelectDestination}
          />
        )}

        {loadingPrograms && (
          <p className="loading-message">Chargement des programmes...</p>
        )}

        {selectedDestination && !selectedTrip && !loadingPrograms && (
          <TripList
            destination={selectedDestination}
            onSelectTrip={setSelectedTrip}
            onBack={() => setSelectedDestination(null)}
          />
        )}

        {selectedTrip && selectedDestination && (
          <TripDetails
            trip={selectedTrip}
            destination={selectedDestination}
            onBack={() => setSelectedTrip(null)}
          />
        )}
      </div>
    </main>
  );
}

export default Home;