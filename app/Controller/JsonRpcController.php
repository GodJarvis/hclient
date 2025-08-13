<?php

declare(strict_types=1);
/**
 * This file is part of Hyperf.
 *
 * @link     https://www.hyperf.io
 * @document https://hyperf.wiki
 * @contact  group@hyperf.io
 * @license  https://github.com/hyperf/hyperf/blob/master/LICENSE
 */

namespace App\Controller;

use App\jsonRpc\Interface\CalculatorServiceInterface;
use Hyperf\Di\Annotation\Inject;
use Hyperf\HttpServer\Annotation\AutoController;

#[AutoController]
class JsonRpcController extends AbstractController
{

    #[Inject]
    public CalculatorServiceInterface $calculatorServiceInterface;

    public function calculateByHttp(): array
    {
        $a = (int)$this->request->input('a', 1);
        $b = (int)$this->request->input('b', 1);
        $addResult = $this->calculatorServiceInterface->add($a, $b);

        return [
            'a' => $a,
            'b' => $b,
            'a + b' => $addResult,
        ];
    }
}
