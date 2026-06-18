import { addInventoryItem, getInventory } from '../../../lib/data';

export async function GET(request) {
  const { searchParams } = new URL(request.url);
  const search = searchParams.get('q') || '';
  const items = await getInventory(search);
  return new Response(JSON.stringify({ items }), { status: 200 });
}

export async function POST(request) {
  const body = await request.json();
  if (!body.name || !body.category || !body.price || !body.stock) {
    return new Response(JSON.stringify({ error: 'Missing inventory fields.' }), { status: 400 });
  }
  const item = await addInventoryItem(body);
  return new Response(JSON.stringify({ item }), { status: 201 });
}
