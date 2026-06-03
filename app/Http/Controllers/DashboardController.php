public function __invoke(Request $request)
{
    return Inertia::render('Dashboard/Index', [
        'ticketCount' => Ticket::count(),
        'assetCount' => Asset::count(),
    ]);
}