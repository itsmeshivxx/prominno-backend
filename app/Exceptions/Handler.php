use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Throwable;

public function render($request, Throwable $e)
{
    if ($request->is('api/*')) {

        // Validation errors
        if ($e instanceof ValidationException) {
            return response()->json([
                'status' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors(),
            ], 422);
        }

        // Unauthorized / Forbidden / Not Found
        if ($e instanceof HttpException) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage() ?: 'HTTP error',
            ], $e->getStatusCode());
        }

        // Any other server error
        return response()->json([
            'status' => false,
            'message' => 'Internal server error',
        ], 500);
    }

    return parent::render($request, $e);
}
