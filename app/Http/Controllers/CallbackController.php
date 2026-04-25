use App\Models\Donation;

class CallbackController extends Controller
{
    public function handle(Request $request)
    {
        $order_id = $request->order_id;
        $status = $request->transaction_status;

        $id = str_replace('DON-', '', $order_id);
        $donation = Donation::find($id);

        if ($status == 'settlement') {
            $donation->status = 'success';
        } elseif ($status == 'pending') {
            $donation->status = 'pending';
        } else {
            $donation->status = 'failed';
        }

        $donation->save();

        return response()->json(['message' => 'ok']);
    }
}