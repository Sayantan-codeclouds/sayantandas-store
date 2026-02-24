use App\Services\ResendService;
use App\Services\MailerService;

public function register(): void
{
    $this->app->singleton(ResendService::class);
    $this->app->singleton(MailerService::class);
}
