<?php
/**
 * This file contains the declaration of the interface IShardManager for managing connections to the DB shards.
 *
 * @package Database
 *
 * @author Oleg Schildt
 */

namespace SmartFactory\Interfaces;

/**
 * Registers database shards and selects their workers directly or through named groups.
 *
 * Implementations may use deterministic client affinity for random selections within each group.
 *
 * @author Oleg Schildt
 */
interface IShardManager extends IInitable
{
    /**
     * Initializes the manager's load-balancing and client-affinity settings.
     *
     * @param array{
     *     pin_shard_to_user_session?: mixed,
     *     user_identificator_getter?: (callable(): (string|int|null))|null,
     *     ...<array-key, mixed>
     * } $parameters
     * Client-affinity settings supported by the standard shard manager.
     *
     * - $parameters["pin_shard_to_user_session"] - a nonempty value enables deterministic shard selection for each client. Defaults to false.
     *
     * - $parameters["user_identificator_getter"] - a callback invoked without arguments when randomDBShard() is called with affinity enabled.
     *   A nonempty string or an integer identifies the client. A null or empty string result uses the IP/User-Agent
     *   fingerprint. The callback defaults to null on each initialization.
     *
     * @return void
     * Applies routing settings while preserving registered shards and cached workers.
     *
     * @throws \Exception
     * If a supplied routing setting is invalid for the implementation.
     *
     * @author Oleg Schildt
     */
    public function init(array $parameters): void;

    /**
     * Registers a uniquely named shard and optionally adds it to a load-balancing group.
     *
     * @param string $shard_name
     * The nonempty unique shard name, including the valid name "0".
     *
     * @param array{
     *     db_type: non-empty-string,
     *     db_server?: scalar|\Stringable|null,
     *     db_port?: scalar|\Stringable|null,
     *     connection_string?: scalar|\Stringable|null,
     *     db_name?: scalar|\Stringable|null,
     *     db_user?: scalar|\Stringable|null,
     *     db_password?: scalar|\Stringable|null,
     *     db_schema?: scalar|\Stringable|null,
     *     default_isolation_level?: string,
     *     isolation_level?: scalar|\Stringable|null,
     *     autoconnect?: mixed,
     *     read_only?: mixed,
     *     connect_timeout?: scalar|null,
     *     read_timeout?: scalar|null,
     *     query_timeout?: scalar|null,
     *     encrypt?: mixed,
     *     trust_server_certificate?: mixed,
     *     save_records_explicit_identity?: mixed,
     *     auto_returning?: mixed,
     *     query_logger?: (callable(array{sql: string, duration_ms: int|float, parameter_types: array<array-key, string>, failed: bool}): mixed)|null,
     *     ...<string, mixed>
     * } $parameters
     * Connection settings forwarded to \SmartFactory\dbworker() when the shard is first accessed.
     * Registration stores the settings and defers connection validation until worker creation.
     * Additional string keys are forwarded to the driver.
     *
     * - $parameters["db_type"] - the driver name used by dbworker(), such as MySQL, MSSQL, PostgreSQL or Oracle.
     *   A custom name must resolve to a registered DBWorker subclass.
     *
     * - $parameters["db_server"] - the server address. Oracle also accepts an Easy Connect or TNS descriptor.
     *
     * - $parameters["db_port"] - the optional TCP port. After string conversion it must contain digits for a port from 1 to 65535.
     *   An empty string or null clears the explicit port.
     *
     * - $parameters["connection_string"] - a complete Oracle Easy Connect or TNS descriptor that takes precedence over db_server.
     *
     * - $parameters["db_name"] - the database name or Oracle service name.
     *
     * - $parameters["db_user"] - the database user name.
     *
     * - $parameters["db_password"] - the database password. An empty password is allowed.
     *
     * - $parameters["db_schema"] - the schema name, interpreted by the selected driver.
     *
     * - $parameters["default_isolation_level"] - the default for start_transaction() when its level is omitted or null. Accepts
     *   READ COMMITTED, REPEATABLE READ and SERIALIZABLE, ignoring case and surrounding whitespace.
     *   The initial default is READ COMMITTED.
     *
     * - $parameters["isolation_level"] - the driver-specific connection isolation level. Supported values depend on the driver.
     *
     * - $parameters["autoconnect"] - a nonempty value opens the connection when the shard's worker is first created.
     *
     * - $parameters["read_only"] - a truthy value requests the driver's supported read-only behavior.
     *
     * - $parameters["connect_timeout"] - the connection timeout in seconds, where supported.
     *
     * - $parameters["read_timeout"] - the read timeout in seconds for MySQL.
     *
     * - $parameters["query_timeout"] - the query or call timeout in seconds, where supported.
     *
     * - $parameters["encrypt"] - a truthy value enables the MSSQL driver's TLS encryption option.
     *
     * - $parameters["trust_server_certificate"] - a truthy value sets the MSSQL driver to trust the server certificate.
     *
     * - $parameters["save_records_explicit_identity"] - a truthy value enables explicit identity handling in MySQL and MSSQL save_records().
     *
     * - $parameters["auto_returning"] - controls Oracle automatic identity retrieval. Defaults to true, and only false disables it.
     *
     * - $parameters["query_logger"] - an optional callback receiving the SQL template, duration in milliseconds, bind parameter type
     *   names and a failure flag. The callback's return value is ignored.
     *
     * @param string $load_balancing_group
     * The optional group name used by randomDBShard().
     *
     * @return bool
     * Returns true on successful registration. Invalid registrations cause an exception.
     *
     * @throws \Exception
     * If the shard name is empty or already registered.
     *
     * @author Oleg Schildt
     */
    public function registerShard(string $shard_name, array $parameters, string $load_balancing_group = ""): bool;

    /**
     * Returns the independently cached worker for a registered shard.
     *
     * The first access creates a worker using the shard's registered connection settings.
     * Later accesses through the same manager reuse it, independently of other shards' workers.
     *
     * @param string $shard_name
     * The name of the shard.
     *
     * @return ?\SmartFactory\DatabaseWorkers\DBWorker
     * Returns the cached or newly created worker, or null if the worker factory returns null.
     *
     * @throws \Exception
     * If the shard is unknown, the driver cannot be created, or connection initialization fails.
     *
     * @author Oleg Schildt
     */
    public function dbshard(string $shard_name): ?\SmartFactory\DatabaseWorkers\DBWorker;

    /**
     * Returns the worker of a randomly selected group member, honoring client affinity if enabled.
     *
     * @param string $load_balancing_group
     * The name of a nonempty registered load-balancing group.
     *
     * @return ?\SmartFactory\DatabaseWorkers\DBWorker
     * Returns the selected shard's worker, or null if the worker factory returns null.
     *
     * @throws \Exception
     * If the group is unknown, the selected shard cannot be initialized, or required
     * client identity is unavailable or invalid.
     *
     * @throws \Throwable
     * If the configured identifier getter throws an exception or error, it is propagated unchanged.
     *
     * @author Oleg Schildt
     */
    public function randomDBShard(string $load_balancing_group): ?\SmartFactory\DatabaseWorkers\DBWorker;
} // IShardManager
