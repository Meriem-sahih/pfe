const API_URL = "http://127.0.0.1:8000";

export function getImageUrl(image) {
  if (!image) return "";

  if (image.startsWith("http://") || image.startsWith("https://")) {
    return image;
  }

  const path = image
    .replace(/^public\//, "")
    .replace(/^\/+/, "");

  if (path.startsWith("storage/")) {
    return `${API_URL}/${path}`;
  }

  return `${API_URL}/${path}`;
}