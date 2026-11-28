<?php
/**
 * This file contains the declaration of the interface IRequestHandler for handling the API requests.
 *
 * @package System
 *
 * @author Oleg Schildt
 */

namespace SmartFactory\Interfaces;

/**
 * Initializes API handlers and optionally supplies a request-throttling service.
 *
 * @author Oleg Schildt
 */
interface IRequestHandler extends IInitable
{
    /**
     * Applies optional dependencies to the request handler.
     *
     * @param array{
     *     throttling_manager?: IRequestThrottlingManager|null,
     *     user_identificator_getter?: (callable(): (string|int|null))|null,
     *     ...<array-key, mixed>
     * } $parameters
     * Request-handler dependencies. Subclasses or other implementations may accept additional settings.
     *
     * - $parameters["throttling_manager"] - the initialized request-throttling manager. Null disables throttling.
     *   Omission preserves the current manager.
     *
     * - $parameters["user_identificator_getter"] - a callback invoked without arguments for each throttled request. A nonempty string or
     *   integer returned by the callback identifies the user. Null or an empty string falls back to the peer IP address.
     *   Omitting the key preserves the current callback. Supplying null removes it.
     *
     * @return void
     * Updates the supplied dependencies without requiring initialization for unthrottled requests.
     *
     * @throws \InvalidArgumentException
     * If throttling_manager is neither null nor an IRequestThrottlingManager implementation,
     * or user_identificator_getter is neither callable nor null.
     *
     * @author Oleg Schildt
     */
    public function init(array $parameters): void;

    /**
     * Assigns the already initialized service that limits incoming requests.
     *
     * @param IRequestThrottlingManager|null $throttling_manager
     * The throttling service, or null to disable throttling.
     *
     * @return void
     * Replaces the manager without reinitializing it or clearing its shared request history.
     *
     * @author Oleg Schildt
     */
    public function setRequestThrottlingManager(?IRequestThrottlingManager $throttling_manager): void;

    /**
     * Retrieves the service currently used to limit incoming requests.
     *
     * @return IRequestThrottlingManager|null
     * Returns the configured service, or null when throttling is disabled.
     *
     * @author Oleg Schildt
     */
    public function getRequestThrottlingManager(): ?IRequestThrottlingManager;

    /**
     * Method that is called to handle the request.
     *
     * @return void
     *
     * @author Oleg Schildt
     */
    public function handleRequest(): void;
} // IRequestHandler
