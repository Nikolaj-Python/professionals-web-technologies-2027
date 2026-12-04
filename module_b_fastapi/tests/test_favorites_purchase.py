import pytest
from httpx import AsyncClient, ASGITransport
from app.main import app


@pytest.fixture
async def client():
    transport = ASGITransport(app=app)
    async with AsyncClient(transport=transport, base_url="http://test") as ac:
        yield ac


@pytest.fixture
async def auth_headers(client):
    await client.post("/register", json={
        "email": "fav_tester@test.com",
        "password": "Test#1pass",
        "name": "Fav Tester",
    })
    resp = await client.post("/auth", json={
        "email": "fav_tester@test.com",
        "password": "Test#1pass",
    })
    if resp.status_code == 200:
        return {"Authorization": f"Bearer {resp.json()['token']}"}
    return {}


@pytest.mark.asyncio
async def test_favorites_unauthorized(client):
    resp = await client.get("/favorites")
    assert resp.status_code == 401


@pytest.mark.asyncio
async def test_add_favorite_missing_recipe(client, auth_headers):
    if not auth_headers:
        pytest.skip("No auth")
    resp = await client.post("/favorites", json={"recipe_id": 99999}, headers=auth_headers)
    assert resp.status_code in (404, 422)


@pytest.mark.asyncio
async def test_purchase_unauthorized(client):
    resp = await client.post("/purchase", json={"recipe_id": 1})
    assert resp.status_code == 401


@pytest.mark.asyncio
async def test_webhook_invalid(client):
    resp = await client.post("/webhook", json={})
    assert resp.status_code == 422


@pytest.mark.asyncio
async def test_webhook_not_found(client):
    resp = await client.post("/webhook", json={
        "purchase_id": "deadbeef" * 4,
        "status": "paid",
    })
    assert resp.status_code == 404


@pytest.mark.asyncio
async def test_purchases_list_auth(client, auth_headers):
    if not auth_headers:
        pytest.skip("No auth")
    resp = await client.get("/purchases", headers=auth_headers)
    assert resp.status_code == 200
    assert isinstance(resp.json(), list)
