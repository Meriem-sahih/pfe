import { Link, useNavigate } from "react-router-dom";
import { useAuth } from "../context/AuthContext";

function Navbar() {
  const { user, loading, logout } = useAuth();
  const navigate = useNavigate();

  async function handleLogout() {
    await logout();
    navigate("/");
  }

  function goToSection(sectionId) {
    navigate("/");
    window.setTimeout(() => {
      document.getElementById(sectionId)?.scrollIntoView({ behavior: "smooth" });
    }, 100);
  }

  return (
    <header className="site-header">
      <Link className="brand" to="/">
        <span className="brand-icon">&#9992;</span>TravelPlus
      </Link>
      <nav className="main-nav" aria-label="Navigation principale">
        <Link to="/">Accueil</Link>
        <button type="button" onClick={() => goToSection("destinations")}>Destinations</button>
        <button type="button" onClick={() => goToSection("about")}>&Agrave; propos</button>
      </nav>
      <div className="account-actions">
        {!loading && user ? (
          <>
            <span className="user-name">{user.name}</span>
            <button className="account-button" type="button" onClick={handleLogout}>D&eacute;connexion</button>
          </>
        ) : (
          !loading && <>
            <Link to="/login">Connexion</Link>
            <Link to="/register">Inscription</Link>
          </>
        )}
      </div>
    </header>
  );
}

export default Navbar;
