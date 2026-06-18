export async function POST(request) {
  const { email } = await request.json();
  if (!email) {
    return new Response(JSON.stringify({ error: 'Email is required.' }), { status: 400 });
  }

  return new Response(JSON.stringify({ message: 'Thanks for joining the heat list!', email }), { status: 201 });
}
