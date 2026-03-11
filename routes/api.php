
 <?php 
 
use App\Http\Controllers\LoanController; 
use Illuminate\Support\Facades\Route; 
 
// Une seule ligne génère les 5 routes CRUD 
Route::apiResource('loans', LoanController::class); 
Route::patch('/loans/{id}/return',[LoanController::class, 'markAsReturned']); // 5. PATCH  /api/loans/{id}/return
// Équivaut à : 
// GET    /api/products          → index()   (liste) 
// POST   /api/products          → store()   (créer) 
// GET    /api/products/{id}     → show()    (détail) 
// PUT    /api/products/{id}     → update()  (modifier) 
// DELETE /api/productdestroy() (supprimer) 