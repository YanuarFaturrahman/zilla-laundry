use axum::{http::StatusCode, routing::post, Json, Router};
use serde::{Deserialize, Serialize};
#[derive(Deserialize, Serialize)]
struct Line { name: String, unit: String, price: u64, qty: f64, days: u32, #[serde(default)] subtotal: u64 }
#[derive(Deserialize)] struct Req { lines: Vec<Line> }
#[derive(Serialize)] struct Res { lines: Vec<Line>, total: u64, days: u32 }
async fn hitung(Json(mut r): Json<Req>) -> Result<Json<Res>, StatusCode> {
    r.lines.retain(|l| l.qty > 0.0);
    if r.lines.is_empty() || r.lines.iter().any(|l| l.qty > 1000.0) { return Err(StatusCode::UNPROCESSABLE_ENTITY); }
    for l in &mut r.lines { l.subtotal = (l.price as f64 * l.qty).round() as u64; }
    let total = r.lines.iter().map(|l| l.subtotal).sum();
    let days = r.lines.iter().map(|l| l.days).max().unwrap_or(1);
    Ok(Json(Res { lines: r.lines, total, days }))
}
#[tokio::main]
async fn main() {
    let l = tokio::net::TcpListener::bind("127.0.0.1:8081").await.unwrap();
    axum::serve(l, Router::new().route("/hitung", post(hitung))).await.unwrap();
}
