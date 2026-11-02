# Microkernel architecture

The application uses a small, stable core and feature plugins. The core owns command parsing, plugin registration, command lookup, and dispatch; it does not contain rental-pricing rules or Eloquent queries.

## Runtime flow

1. `CoreProvider` binds core services and loads only plugin classes listed in `config/plugins.php`.
2. `PluginManager` validates each plugin identity and its complete command map before registration.
3. `PluginRegistry` normalizes command names, validates handler contracts, and atomically adds a plugin's handlers.
4. `CalculatorController` validates the HTTP contract, translates UI field names into the calculator command payload, and calls `Core::execute`.
5. `CommandRouter` resolves the handler from the registry and asks Laravel's container to construct it.
6. `CalculateRentalHandler` delegates to `RentalCalculatorService`, which owns rental domain calculations and persistence queries.

## Dependency rules

- Core depends only on core contracts, exceptions, and Laravel's container abstraction.
- Plugins may depend on core contracts and application/domain infrastructure; the core must never import a concrete plugin.
- HTTP controllers are adapters. They do not implement rental formulas or query property tables directly.
- Plugin activation is configuration-driven through `config/plugins.php`.
- A plugin's commands are validated as a batch before the registry changes, avoiding partially registered plugins.

## Adding a plugin

Implement `PluginInterface`, provide a unique name and a map of command names to `CommandHandlerInterface` implementations, then add its class to `plugins.enabled`. Do not add plugin-specific `use` statements to the core provider.

## Quality gates

The tests cover command normalization, handler contract validation, atomic registration, and HTTP-to-plugin dispatch. Extend them with plugin isolation, failure handling, and regression tests whenever a plugin or command contract changes.
