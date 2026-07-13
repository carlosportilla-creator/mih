/**
 * @OA\Info(
 *     version="1.0.0",
 *     title="API MIH System",
 *     description="Documentación de la API del Sistema MIH",
 *     @OA\Contact(
 *         email="soporte@mihsystem.com",
 *         name="Soporte MIH System"
 *     ),
 *     @OA\License(
 *         name="Apache 2.0",
 *         url="http://www.apache.org/licenses/LICENSE-2.0.html"
 *     )
 * )
 * 
 * @OA\Server(
 *     url=URL_BASE,
 *     description="Servidor Principal"
 * )
 * 
 * @OA\SecurityScheme(
 *     type="http",
 *     scheme="bearer",
 *     bearerFormat="JWT",
 *     securityScheme="bearerAuth"
 * )
 * 
 * @OA\Tag(
 *     name="Autenticación",
 *     description="Endpoints relacionados con la autenticación"
 * )
 */ 